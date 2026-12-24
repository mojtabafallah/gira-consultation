<?php

namespace GiraConsult;

defined('ABSPATH') || exit;

// فرم عمومی فقط به امکان ثبت نیاز دارد.
interface RequestWriter
{
    /** @param array{fullname:string,mobile:string,service:string,details:string} $data */
    public function insert(array $data): bool;
}

interface RequestManager
{
    public function count(): int;

    /** @return object[] */
    public function latest(int $limit, int $offset): array;

    public function setFollowed(int $id, bool $followed): bool;
}