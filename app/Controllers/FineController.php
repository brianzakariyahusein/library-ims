<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Models\Fine;
use App\Services\FineService;
use DomainException;
use PDO;

final class FineController
{
    private readonly Fine $fines;
    private readonly FineService $fineService;

    public function __construct(PDO $db)
    {
        $this->fines = new Fine($db);
        $this->fineService = new FineService($db, (int) config('app.fine_per_day', 1000));
    }

    public function index(): void
    {
        $status = (string) ($_GET['status'] ?? 'all');
        $filter = in_array($status, Fine::STATUSES, true) ? $status : null;
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = (int) config('app.per_page', 10);

        $result = $this->fines->paginate($filter, $page, $perPage);
        $totalPages = max(1, (int) ceil($result['total'] / $perPage));

        if ($page > $totalPages) {
            $page = $totalPages;
            $result = $this->fines->paginate($filter, $page, $perPage);
        }

        render('fines/index', [
            'title' => 'Fines',
            'styles' => ['pages/fines.css'],
            'fines' => $result['items'],
            'total' => $result['total'],
            'status' => $filter ?? 'all',
            'page' => $page,
            'totalPages' => $totalPages,
            'isAdmin' => Auth::isAdmin(),
        ]);
    }

    public function pay(string $id): void
    {
        verify_csrf();

        try {
            $this->fineService->pay((int) $id);
            flash('success', 'Fine marked as paid.');
        } catch (DomainException $exception) {
            flash('error', $exception->getMessage());
        }

        redirect('fines');
    }

    public function waive(string $id): void
    {
        verify_csrf();

        try {
            $this->fineService->waive((int) $id);
            flash('success', 'Fine waived.');
        } catch (DomainException $exception) {
            flash('error', $exception->getMessage());
        }

        redirect('fines');
    }
}
