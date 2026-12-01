<?php
class Document {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function readAll(string $search = '', string $status = ''): array {
        $sql = "SELECT d.*, c.full_name AS counterparty_name, t.type_name, u.full_name AS author_name
                FROM documents d
                JOIN counterparties c ON d.id_counterparty = c.id_counterparty
                JOIN doc_types t ON d.id_type = t.id_type
                JOIN users u ON d.id_user = u.id_user
                WHERE 1=1";
        $params = [];

        if ($search !== '') {
            $sql .= " AND (d.reg_number LIKE :q OR d.title LIKE :q2 OR c.full_name LIKE :q3)";
            $like = '%' . $search . '%';
            $params[':q'] = $like;
            $params[':q2'] = $like;
            $params[':q3'] = $like;
        }
        if ($status !== '') {
            $sql .= " AND d.status = :status";
            $params[':status'] = $status;
        }

        $sql .= " ORDER BY d.created_date DESC, d.id_document DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function readOne(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM documents WHERE id_document = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $regNumber, string $title, string $createdDate, string $status, ?string $filePath, int $idCounterparty, int $idType, int $idUser): bool {
        $stmt = $this->conn->prepare(
            "INSERT INTO documents (reg_number, title, created_date, status, file_path, id_counterparty, id_type, id_user)
             VALUES (:reg_number, :title, :created_date, :status, :file_path, :id_counterparty, :id_type, :id_user)"
        );
        return $stmt->execute([
            ':reg_number' => trim($regNumber),
            ':title' => trim($title),
            ':created_date' => $createdDate,
            ':status' => $status,
            ':file_path' => $filePath,
            ':id_counterparty' => $idCounterparty,
            ':id_type' => $idType,
            ':id_user' => $idUser,
        ]);
    }

    public function update(int $id, string $regNumber, string $title, string $createdDate, string $status, ?string $filePath, int $idCounterparty, int $idType): bool {
        $stmt = $this->conn->prepare(
            "UPDATE documents
             SET reg_number = :reg_number, title = :title, created_date = :created_date,
                 status = :status, file_path = :file_path, id_counterparty = :id_counterparty, id_type = :id_type
             WHERE id_document = :id"
        );
        return $stmt->execute([
            ':id' => $id,
            ':reg_number' => trim($regNumber),
            ':title' => trim($title),
            ':created_date' => $createdDate,
            ':status' => $status,
            ':file_path' => $filePath,
            ':id_counterparty' => $idCounterparty,
            ':id_type' => $idType,
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM documents WHERE id_document = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function getStats(): array {
        return [
            'total_docs' => (int)$this->conn->query("SELECT COUNT(*) FROM documents")->fetchColumn(),
            'approved_docs' => (int)$this->conn->query("SELECT COUNT(*) FROM documents WHERE status = 'Согласован'")->fetchColumn(),
            'pending_docs' => (int)$this->conn->query("SELECT COUNT(*) FROM documents WHERE status IN ('На проверке', 'На доработке')")->fetchColumn(),
            'total_counterparties' => (int)$this->conn->query("SELECT COUNT(*) FROM counterparties")->fetchColumn(),
            'by_status' => $this->conn->query("SELECT status, COUNT(*) AS cnt FROM documents GROUP BY status ORDER BY cnt DESC")->fetchAll(),
            'by_type' => $this->conn->query("SELECT t.type_name, COUNT(d.id_document) AS cnt FROM doc_types t LEFT JOIN documents d ON t.id_type = d.id_type GROUP BY t.id_type ORDER BY cnt DESC")->fetchAll(),
        ];
    }
}