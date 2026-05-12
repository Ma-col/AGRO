<?php
class User {
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }

    public function validateINN($inn) {
        $inn = (string)$inn;
        if (!preg_match('/^\d{10}$|^\d{12}$/', $inn)) return false;

        $check = function($inn, $coefficients) {
            $sum = 0;
            foreach ($coefficients as $i => $v) {
                $sum += (int)$inn[$i] * $v;
            }
            return ($sum % 11) % 10;
        };

        if (strlen($inn) === 10) {
            return $check($inn, [2, 4, 10, 3, 5, 9, 4, 6, 8]) === (int)$inn[9];
        } else {
            $c11 = $check($inn, [7, 2, 4, 10, 3, 5, 9, 4, 6, 8, 0]);
            $c12 = $check($inn, [3, 7, 2, 4, 10, 3, 5, 9, 4, 6, 8, 0]);
            return ($c11 === (int)$inn[10]) && ($c12 === (int)$inn[11]);
        }
    }

    public function findByUsername($username) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }

    public function register($username, $password, $inn, $company_name) {
        if (!$this->validateINN($inn)) return "Некорректный контрольный разряд ИНН.";
        $hash = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $this->pdo->prepare("INSERT INTO users (username, password_hash, inn, company_name, role) VALUES (?, ?, ?, ?, 'client')");
            $stmt->execute([$username, $hash, $inn, $company_name]);
            return true;
        } catch (PDOException $e) { return "Логин или ИНН уже используются."; }
    }
}