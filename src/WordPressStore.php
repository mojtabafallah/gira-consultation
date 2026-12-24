<?php

namespace GiraConsult;

defined('ABSPATH') || exit;

final class WordPressStore implements RequestWriter, RequestManager
{
    private \wpdb $db;

    public function __construct(\wpdb $db)
    {
        $this->db = $db;
    }

    private function table(): string
    {
        return $this->db->prefix . Installer::TABLE;
    }

    public function insert(array $data): bool
    {
        $data['created'] = current_time('mysql');

        return $this->db->insert($this->table(), $data) === 1;
    }

    public function count(): int
    {
        return (int) $this->db->get_var("SELECT COUNT(*) FROM {$this->table()}");
    }

    public function latest(int $limit, int $offset): array
    {
        $query = $this->db->prepare(
            "SELECT * FROM {$this->table()} ORDER BY id DESC LIMIT %d OFFSET %d",
            $limit,
            $offset
        );

        return $this->db->get_results($query) ?: [];
    }

    public function setFollowed(int $id, bool $followed): bool
    {
        // صفر می‌تواند به معنی یکسان بودن وضعیت قبلی و جدید باشد.
        return false !== $this->db->update(
            $this->table(),
            ['followed' => (int) $followed],
            ['id' => $id],
            ['%d'],
            ['%d']
        );
    }
}