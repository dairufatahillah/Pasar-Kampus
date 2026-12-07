<?php

use Cloudinary\Cloudinary as CloudinaryClient;
use Cloudinary\Configuration\Configuration;

interface ObjectStorage
{
	public static function store(string $target_dir, array $file, string $new_namefile): bool;

	public static function check(string $dir_file): bool;

	public static function delete(string $dir_file): bool;

	public static function resolve(string $dir_file): string;
}

class Local implements ObjectStorage
{
	/** Absolute root every stored file lives under; resolved on first use. */
	private static ?string $upload_dir = null;

	private static function base(): ?string
	{
		if (self::$upload_dir === null) {
			self::$upload_dir = dirname(__DIR__) . '/public/uploads';
		}
		if (!is_dir(self::$upload_dir) && !@mkdir(self::$upload_dir, 0775, true) && !is_dir(self::$upload_dir)) {
			return null;
		}

		$base = realpath(self::$upload_dir);

		return $base === false ? null : $base;
	}

	public static function store(string $target_dir, array $file, string $new_namefile): bool
	{
		if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name']) || $new_namefile === '' || basename($new_namefile) !== $new_namefile) {
			return false;
		}

		$base = self::base();
		if ($base === null) {
			return false;
		}

		$target = rtrim($base . '/' . trim($target_dir, '/'), '/');
		if (!is_dir($target) && !@mkdir($target, 0775, true) && !is_dir($target)) {
			return false;
		}
		$target = realpath($target);
		if ($target === false || ($target !== $base && !str_starts_with($target, $base . DIRECTORY_SEPARATOR))) {
			return false;
		}

		return @move_uploaded_file($file['tmp_name'], $target . DIRECTORY_SEPARATOR . $new_namefile);
	}

	public static function check(string $dir_file): bool
	{
		$base = self::base();
		if ($base === null) {
			return false;
		}

		$file = realpath($base . '/' . ltrim($dir_file, '/'));

		return $file !== false && is_file($file) && str_starts_with($file, $base . DIRECTORY_SEPARATOR);
	}

	public static function delete(string $dir_file): bool
	{
		$base = self::base();
		if ($base === null || !self::check($dir_file)) {
			return false;
		}

		return unlink($base . '/' . ltrim($dir_file, '/'));
	}

	/** Turns a stored relative path into a public URL; absolute values pass through. */
	public static function resolve(string $dir_file): string
	{
		if ($dir_file === '' || preg_match('~^(https?:)?//|^/~', $dir_file) === 1) {
			return $dir_file;
		}

		return upload($dir_file);
	}
}

class Cloudinary implements ObjectStorage
{
	/** Lazily built SDK client; null when CLOUDINARY_URL is absent or invalid. */
	private static ?CloudinaryClient $client = null;
	private static bool $client_ready = false;

	private static function client(): ?CloudinaryClient
	{
		if (self::$client_ready) {
			return self::$client;
		}
		self::$client_ready = true;

		$url = $_ENV['CLOUDINARY_URL'] ?? getenv('CLOUDINARY_URL');
		if (!is_string($url) || trim($url) === '') {
			return self::$client = null;
		}

		try {
			$config = Configuration::fromCloudinaryUrl(trim($url));
			$config->url->secure = true;
			self::$client = new CloudinaryClient($config);
		} catch (Throwable $error) {
			error_log('Cloudinary configuration error: ' . $error->getMessage());
			self::$client = null;
		}

		return self::$client;
	}

	/** Strips the file extension: Cloudinary public IDs exclude it. */
	private static function public_id(string $dir_file): string
	{
		$path = ltrim($dir_file, '/');
		$dir = pathinfo($path, PATHINFO_DIRNAME);
		$name = pathinfo($path, PATHINFO_FILENAME);
		if ($name === '') {
			return '';
		}

		return ($dir === '.' || $dir === '') ? $name : $dir . '/' . $name;
	}

	public static function store(string $target_dir, array $file, string $new_namefile): bool
	{
		if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name']) || $new_namefile === '' || basename($new_namefile) !== $new_namefile) {
			return false;
		}
		$client = self::client();
		if ($client === null) {
			return false;
		}

		$folder = trim($target_dir, '/');
		$publicId = pathinfo($new_namefile, PATHINFO_FILENAME);
		if ($publicId === '') {
			return false;
		}

		try {
			$client->uploadApi()->upload($file['tmp_name'], [
				'folder' => $folder,
				'public_id' => $publicId,
				'resource_type' => 'image',
				'use_filename' => false,
				'unique_filename' => false,
				'overwrite' => true,
			]);
		} catch (Throwable $error) {
			error_log('Cloudinary upload failed: ' . $error->getMessage());

			return false;
		}

		return true;
	}

	public static function check(string $dir_file): bool
	{
		$client = self::client();
		$publicId = self::public_id($dir_file);
		if ($client === null || $publicId === '') {
			return false;
		}

		try {
			$client->adminApi()->asset($publicId, ['resource_type' => 'image', 'type' => 'upload']);
		} catch (Throwable $error) {
			return false;
		}

		return true;
	}

	public static function delete(string $dir_file): bool
	{
		$client = self::client();
		$publicId = self::public_id($dir_file);
		if ($client === null || $publicId === '') {
			return false;
		}

		try {
			$result = $client->uploadApi()->destroy($publicId, ['resource_type' => 'image', 'invalidate' => true]);
		} catch (Throwable $error) {
			error_log('Cloudinary delete failed: ' . $error->getMessage());

			return false;
		}

		return ($result['result'] ?? '') === 'ok';
	}

	/** Builds a Cloudinary delivery URL; absolute values pass through. */
	public static function resolve(string $dir_file): string
	{
		if ($dir_file === '' || preg_match('~^(https?:)?//|^/~', $dir_file) === 1) {
			return $dir_file;
		}
		$client = self::client();
		$publicId = self::public_id($dir_file);
		if ($client === null || $publicId === '') {
			return $dir_file;
		}

		return (string) $client->image($publicId)->addTransformation('f_auto,q_auto');
	}
}

/**
 * Active object storage driver. Change the parent to switch provider:
 * `extends Local` for local disk, `extends Cloudinary` for Cloudinary.
 */
class Storage extends Cloudinary
{
}