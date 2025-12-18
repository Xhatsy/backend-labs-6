<?php

namespace App\Models;

use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements AuthenticatableContract
{
    /**
     * Атрибути користувача, які приходять з Keycloak.
     */
    protected $attributes = [];

    /**
     * Ініціалізація користувача з атрибутами.
     */
    public function __construct(array $attributes = [])
    {
        parent::__construct();
        $this->attributes = $attributes;
    }

    /**
     * Отримати ім'я користувача.
     */
    public function getAuthIdentifierName()
    {
        return 'sub'; // subject (ID користувача у Keycloak)
    }

    /**
     * Отримати унікальний ідентифікатор користувача.
     */
    public function getAuthIdentifier()
    {
        return $this->attributes['sub'] ?? null;
    }

    /**
     * Перевірити, чи користувач має певну роль.
     */
    public function hasRole(string $role): bool
    {
        return in_array($role, $this->roles());
    }

    /**
     * Отримати список ролей з access token.
     */
    public function roles(): array
    {
        return $this->attributes['realm_access']['roles'] ?? [];
    }

    /**
     * Доступ до атрибутів користувача як до властивостей.
     */
    public function __get($key)
    {
        return $this->attributes[$key] ?? null;
    }

    /**
     * Чи задано атрибут.
     */
    public function __isset($key)
    {
        return isset($this->attributes[$key]);
    }

    /**
     * Отримати всі атрибути.
     */
    public function getAttributes(): array
    {
        return $this->attributes;
    }
}
