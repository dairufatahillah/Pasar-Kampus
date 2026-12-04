<?php

declare(strict_types=1);

Session::role_include('admin');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    redirect('/admin/kampus', 303);
}

function single(): ?array
{
    $id = (int) ($_GET['id'] ?? 0);
    return DB::fetch(DB::query(
        'SELECT campus_id AS id, campus_name AS nama FROM campuses WHERE campus_id = ?',
        [$id]
    )) ?: null;
}

function table(): array
{
    $draw = max(0, (int) ($_GET['draw'] ?? 0));
    $start = max(0, (int) ($_GET['start'] ?? 0));
    $length = (int) ($_GET['length'] ?? 10);
    $length = $length < 1 ? 10 : min($length, 100);
    $search = $_GET['search']['value'] ?? '';
    $search = is_string($search) ? trim($search) : '';
    $where = '';
    $bindings = [];
    if ($search !== '') {
        $where = ' WHERE c.campus_name ILIKE :name';
        $bindings = [':name' => '%' . $search . '%'];
    }

    $total = (int) DB::fetch(DB::query('SELECT COUNT(*) AS total FROM campuses'))['total'];
    $filtered = (int) DB::fetch(DB::query('SELECT COUNT(*) AS total FROM campuses c' . $where, $bindings))['total'];
    $orderColumns = [0 => 'c.campus_id', 1 => 'c.campus_name', 2 => 'COUNT(p.user_id)'];
    $orderIndex = (int) ($_GET['order'][0]['column'] ?? 0);
    $order = $orderColumns[$orderIndex] ?? 'c.campus_id';
    $direction = strtolower((string) ($_GET['order'][0]['dir'] ?? 'asc')) === 'desc' ? 'DESC' : 'ASC';
    $rows = DB::query(
        'SELECT c.campus_id AS id, c.campus_name AS nama,
            COUNT(p.user_id) AS "jmlPengguna"
         FROM campuses c
         LEFT JOIN (
             SELECT DISTINCT ON (user_id) user_id, campus
             FROM user_profiles
             ORDER BY user_id, profile_id DESC
         ) p ON p.campus = c.campus_name' . $where .
        " GROUP BY c.campus_id, c.campus_name ORDER BY {$order} {$direction} LIMIT :limit OFFSET :offset",
        [...$bindings, ':limit' => $length, ':offset' => $start],
        'fetchAll'
    );
    return [
        'draw' => $draw,
        'recordsTotal' => $total,
        'recordsFiltered' => $filtered,
        'data' => $rows,
    ];
}

function handle(): void
{
    $query = $_GET['query'] ?? 'table';

    try {
        if ($query === 'single') {
            $data = single();
            if ($data === null) {
                response_json(['error' => 'Kampus tidak ditemukan.'], 404);
            }
            response_json($data, 200);
        } elseif ($query === 'table') {
            response_json(table(), 200);
        } else {
            throw new InvalidArgumentException('Query kampus tidak valid.');
        }
    } catch (InvalidArgumentException $error) {
        response_json(['error' => $error->getMessage()], 400);
    } catch (Throwable $error) {
        error_log($error->getMessage());
        response_json(['error' => 'Terjadi kesalahan server.'], 500);
    }
}

handle();
