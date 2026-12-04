<?php

interface Storage
{
	public static function store(string $target_dir, array $file, string $new_namefile): bool;

	public static function check(string $dir_file): bool;

	public static function delete(string $dir_file): bool;

	public static function resolve(string $dir_file): string;
}

class Local implements Storage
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
