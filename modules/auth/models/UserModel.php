
<?php
/**
 * AI Prompt:
 * Buat dan sesuaikan UserModel untuk fitur Edit Profil SecondMove
 * menggunakan PHP Native, PDO, dan tabel users.
 */

class UserModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM users WHERE email = :email LIMIT 1"
        );

        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    public function findById(int $userId): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT user_id, full_name, email, whatsapp_number,
                    address, profile_photo, role, account_status,
                    created_at, updated_at
             FROM users
             WHERE user_id = :user_id
             LIMIT 1"
        );

        $stmt->execute(['user_id' => $userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO users
                (full_name, email, password_hash, whatsapp_number,
                 role, account_status)
             VALUES
                (:full_name, :email, :password_hash,
                 :whatsapp_number, 'user', 'active')"
        );

        return $stmt->execute([
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'password_hash' => $data['password_hash'],
            'whatsapp_number' => $data['whatsapp_number']
        ]);
    }

    public function updateProfile(int $userId, array $data): bool
    {
        $sql = "UPDATE users
                SET full_name = :full_name,
                    email = :email,
                    whatsapp_number = :whatsapp_number,
                    address = :address,
                    profile_photo = COALESCE(:profile_photo, profile_photo),
                    updated_at = CURRENT_TIMESTAMP
                WHERE user_id = :user_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'whatsapp_number' => $data['whatsapp_number'],
            'address' => $data['address'] ?? '',
            'profile_photo' => $data['profile_photo'] ?? null,
            'user_id' => $userId
        ]);
    }

    public function emailExistsForOtherUser(
        string $email,
        int $userId
    ): bool {
        $stmt = $this->db->prepare(
            "SELECT user_id
             FROM users
             WHERE email = :email
               AND user_id <> :user_id
             LIMIT 1"
        );

        $stmt->execute([
            'email' => $email,
            'user_id' => $userId
        ]);

        return (bool) $stmt->fetchColumn();
    }

    public function updateLastModified(int $userId): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE users
             SET updated_at = CURRENT_TIMESTAMP
             WHERE user_id = :user_id"
        );

        return $stmt->execute(['user_id' => $userId]);
    }
}
