<?php

namespace GiraConsult;

defined('ABSPATH') || exit;

final class FormController
{
    private RequestWriter $writer;
    private RequestValidator $validator;
    private array $services;

    public function __construct(RequestWriter $writer, RequestValidator $validator, array $services)
    {
        $this->writer = $writer;
        $this->validator = $validator;
        $this->services = $services;
    }

    public function register(): void
    {
        add_action('template_redirect', [$this, 'show']);
    }

    public function show(): void
    {
        $pageId = (int) get_option(PAGE_OPTION);
        if (!$pageId || !is_page($pageId)) {
            return;
        }

        nocache_headers();
        $posted = $_SERVER['REQUEST_METHOD'] === 'POST';
        $values = $this->validator->normalize($posted ? wp_unslash($_POST) : []);
        $error = $posted ? $this->submit($values) : null;
        $sent = !$posted && ($_GET['sent'] ?? '') === '1';
        $services = $this->services;

        wp_enqueue_style('gira-consult', plugins_url('assets/style.css', PLUGIN_FILE), [], VERSION);
        wp_enqueue_script('gira-form', plugins_url('assets/form.js', PLUGIN_FILE), [], VERSION, true);
        require dirname(__DIR__) . '/views/form.php';
        exit;
    }

    private function submit(array $values): string
    {
        check_admin_referer('gira_send', 'gira_nonce');

        $error = $this->validator->firstError($values);
        if ($error !== null) {
            return $error;
        }

        if (!$this->writer->insert($values)) {
            return 'ثبت انجام نشد. دوباره تلاش کنید.';
        }

        // بارگذاری دوباره صفحه پس از ثبت موفق، فرم را دوباره ارسال نمی‌کند.
        wp_safe_redirect(add_query_arg('sent', '1', get_permalink()) . '#consult', 303);
        exit;
    }
}