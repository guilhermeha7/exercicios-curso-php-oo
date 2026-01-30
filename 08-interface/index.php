<?php
interface UserRepositoryInterface {
    public function getUsers(): array;
    public function getUserById(int $id): ?array;
    public function create(array $userData): void;
    public function update(int $id, array $userData): void;
    public function delete(int $id): void;
}

class UserRepository implements UserRepositoryInterface {
    private array $users = [];

    public function getUsers(): array {
        return $this->users;
    }

    public function getUserById(int $id): ?array {
        return $this->users[$id] ?? null;
    }

    public function create(array $userData): void {
        $this->users[] = $userData;
    }

    public function update(int $id, array $userData): void {
        if (isset($this->users[$id])) {
            $this->users[$id] = array_merge($this->users[$id], $userData);
        }
    }

    public function delete(int $id): void {
        unset($this->users[$id]);
    }
}