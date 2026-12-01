<?php
class Approval {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function readAll(?int $docId = null): array {
        $sql = "SELECT a.*, d.reg_number, d.title AS doc_title, c.full_name AS counterparty_name
                FROM approvals a
                JOIN documents d ON a.id_document = d.id_document
                JOIN counterparties c ON d.id_counterparty = c.id_counterparty";
        $params = [];
        if ($docId !== null) {
            $sql .= " WHERE a.id_document = :doc_id";
            $params[':doc_id'] = $docId;
        }
        $sql .= " ORDER BY a.review_date DESC, a.id_approval DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function create(string $stageName, string $reviewDate, string $decision, string $comment, int $idDocument): bool {
        $stmt = $this->conn->prepare(
            "INSERT INTO approvals (stage_name, review_date, decision, comment, id_document)
             VALUES (:stage_name, :review_date, :decision, :comment, :id_document)"
        );
        return $stmt->execute([
            ':stage_name' => trim($stageName),
            ':review_date' => $reviewDate,
            ':decision' => $decision,
            ':comment' => trim($comment),
            ':id_document' => $idDocument,
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM approvals WHERE id_approval = :id");
        return $stmt->execute([':id' => $id]);
    }
}