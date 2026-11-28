<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Validator;
use App\Models\Fine;
use App\Models\Loan;
use App\Models\Member;
use PDO;

final class MemberController
{
    private readonly Member $members;
    private readonly Loan $loans;
    private readonly Fine $fines;

    public function __construct(PDO $db)
    {
        $this->members = new Member($db);
        $this->loans = new Loan($db);
        $this->fines = new Fine($db);
    }

    public function index(): void
    {
        $search = trim((string) ($_GET['q'] ?? ''));
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = (int) config('app.per_page', 10);

        $result = $this->members->paginate($search, $page, $perPage);
        $totalPages = max(1, (int) ceil($result['total'] / $perPage));

        if ($page > $totalPages) {
            $page = $totalPages;
            $result = $this->members->paginate($search, $page, $perPage);
        }

        render('members/index', [
            'title' => 'Members',
            'styles' => ['pages/members.css'],
            'members' => $result['items'],
            'total' => $result['total'],
            'search' => $search,
            'page' => $page,
            'totalPages' => $totalPages,
        ]);
    }

    public function create(): void
    {
        render('members/create', [
            'title' => 'Add Member',
            'styles' => ['pages/members.css'],
            'errors' => [],
            'values' => [],
        ]);
    }

    public function store(): void
    {
        verify_csrf();

        $data = $this->input($_POST);
        $errors = Validator::validateMember($data, true);

        if (!isset($errors['member_code']) && $this->members->codeExists($data['member_code'])) {
            $errors['member_code'] = 'Member code is already registered.';
        }

        if ($errors !== []) {
            http_response_code(422);
            render('members/create', [
                'title' => 'Add Member',
                'styles' => ['pages/members.css'],
                'errors' => $errors,
                'values' => $data,
            ]);

            return;
        }

        $data['status'] = 'active';
        $id = $this->members->create($data);
        flash('success', 'Member registered successfully.');
        redirect('members/' . $id);
    }

    public function show(string $id): void
    {
        $member = $this->members->find((int) $id);

        if ($member === null) {
            abort(404, 'Member not found.');
        }

        $memberId = (int) $member['id'];

        render('members/detail', [
            'title' => 'Member Details',
            'styles' => ['pages/members.css'],
            'member' => $member,
            'activeLoans' => $this->loans->activeCountForMember($memberId),
            'loanHistory' => $this->loans->historyForMember($memberId),
            'unpaidFines' => $this->fines->unpaidCountForMember($memberId),
        ]);
    }

    public function edit(string $id): void
    {
        $member = $this->members->find((int) $id);

        if ($member === null) {
            abort(404, 'Member not found.');
        }

        render('members/edit', [
            'title' => 'Edit Member',
            'styles' => ['pages/members.css'],
            'member' => $member,
            'errors' => [],
            'values' => $member,
        ]);
    }

    public function update(string $id): void
    {
        verify_csrf();

        $memberId = (int) $id;
        $member = $this->members->find($memberId);

        if ($member === null) {
            abort(404, 'Member not found.');
        }

        $data = $this->input($_POST);
        $data['status'] = (string) ($_POST['status'] ?? '');
        $errors = Validator::validateMember($data, false);

        if (!isset($errors['member_code']) && $this->members->codeExists($data['member_code'], $memberId)) {
            $errors['member_code'] = 'Member code is already registered.';
        }

        if ($errors !== []) {
            http_response_code(422);
            render('members/edit', [
                'title' => 'Edit Member',
                'styles' => ['pages/members.css'],
                'member' => $member,
                'errors' => $errors,
                'values' => array_merge($member, $data),
            ]);

            return;
        }

        $this->members->update($memberId, $data);
        flash('success', 'Member updated successfully.');
        redirect('members/' . $memberId);
    }

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    private function input(array $input): array
    {
        return [
            'member_code' => trim((string) ($input['member_code'] ?? '')),
            'full_name' => trim((string) ($input['full_name'] ?? '')),
            'phone' => trim((string) ($input['phone'] ?? '')),
            'email' => trim((string) ($input['email'] ?? '')),
            'address' => trim((string) ($input['address'] ?? '')),
        ];
    }
}
