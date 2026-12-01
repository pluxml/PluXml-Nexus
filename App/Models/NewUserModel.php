<?php
/**
 * NewUserModel
 */

namespace App\Models;

use Psr\Container\ContainerInterface;

class NewUserModel extends Model
{
    private $username;
    private $password;
    private $email;
    private $website;
    private $token;
    private $tokenExpire;

    public function __construct(ContainerInterface $container, array $user)
    {
        parent::__construct($container);

        $this->username = $user['username'];
        // The password is only sent by the signup form, not by the profile form
        $this->password = isset($user['password']) ? password_hash($user['password'], PASSWORD_BCRYPT) : NULL;
        $this->email = $user['email'];
        $this->website = !empty($user['website']) ? $user['website'] : NULL;

        // L'inscription utilise la durée configurée, pas le défaut de 24 h
        // conservé pour la réinitialisation de mot de passe.
        $token = parent::generateToken(AUTH_SIGNUP_LIFETIME);
        $this->token = $token['token'];
        $this->tokenExpire = $token['expire'];
    }

    public function saveNewUser(): bool
    {
        return $this->pdoService->insert("INSERT INTO users SET username = :username, password = :password, email = :email, website = :website, role = '', token = :token, tokenexpire = :tokenexpire", [
            'username' => $this->username,
            'password' => $this->password,
            'email' => $this->email,
            'website' => $this->website,
            'token' => $this->token,
            'tokenexpire' => $this->tokenExpire,
        ]);
    }

    public function updateUser(): bool
    {
        return $this->pdoService->insert('UPDATE users SET email = :email, website = :website WHERE username = :username', [
            'email' => $this->email,
            'website' => $this->website,
            'username' => $this->username,
        ]);
    }
}
