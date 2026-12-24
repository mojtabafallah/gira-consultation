<?php

namespace GiraConsult;

defined('ABSPATH') || exit;

final class FormController
{
    private RequestWriter $writer;
    private RequestValidator $validator;
    private array $services;
    private int $instance = 0;
    private ?string $error = null;
    private array $submitted = [];

    public function __construct(RequestWriter $writer, RequestValidator $validator, array $services)
    {
        $this->writer = $writer;
        $this->validator = $validator;
        $this->services = $services;
    }

    public function register(): void
    {
        add_shortcode('gira_consultation', [$this, 'render']);
        add_action('wp_ajax_gira_submit', [$this, 'handleAjax']);
        add_action('wp_ajax_nopriv_gira_submit', [$this, 'handleAjax']);
        add_action('template_redirect', [$this, 'handlePost']);
    }

    public function handleAjax(): void
    {
        $id = $_POST['gira_instance'] ?? '';
        if (!is_string($id) || !check_ajax_referer('gira_send_' . $id, 'gira_nonce', false)) {
            wp_send_json_error(['message' => 'اعتبار فرم تمام شده است. صفحه را تازه کنید.'], 403);
        }

        $error = $this->save($this->validator->normalize(wp_unslash($_POST)));
        if ($error !== null) {
            wp_send_json_error(['message' => $error->get_error_message()], $error->get_error_data());
        }

        wp_send_json_success(['message' => 'درخواست شما با موفقیت ثبت شد.']);
    }

    // در صورت غیرفعال بودن جاوااسکریپت، ارسال معمولی همچنان کار می‌کند.
    public function handlePost(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !isset($_POST['gira_instance'])) {
            return;
        }

        $id = sanitize_key(is_string($_POST['gira_instance']) ? $_POST['gira_instance'] : '');
        check_admin_referer('gira_send_' . $id, 'gira_nonce');
        nocache_headers();

        $this->submitted = $this->validator->normalize(wp_unslash($_POST));
        $error = $this->save($this->submitted);
        if ($error !== null) {
            $this->error = $error->get_error_message();
            return;
        }

        wp_safe_redirect(add_query_arg('gira_sent', $id) . '#' . $id, 303);
        exit;
    }

    // هر دو مسیر ارسال، اعتبارسنجی و ذخیره‌سازی یکسان دارند.
    private function save(array $values): ?\WP_Error
    {
        $message = $this->validator->firstError($values);
        if ($message !== null) {
            return new \WP_Error('invalid_request', $message, 422);
        }

        if (!$this->writer->insert($values)) {
            return new \WP_Error('save_failed', 'ثبت انجام نشد. دوباره تلاش کنید.', 500);
        }

        return null;
    }

    public function render(): string
    {
        // در برگه‌ای با چند فرم، پیام و مقادیر فقط در فرم ارسال‌شده نمایش داده می‌شوند.
        $id = 'gira-consult-' . ++$this->instance;
        $posted = ($_POST['gira_instance'] ?? '') === $id;
        $values = $posted ? $this->submitted : $this->validator->normalize([]);
        $error = $posted ? $this->error : null;
        $sent = !isset($_POST['gira_instance']) && ($_GET['gira_sent'] ?? '') === $id;
        $services = $this->services;

        wp_enqueue_style('gira-consult', plugins_url('assets/style.css', PLUGIN_FILE), [], VERSION);
        wp_enqueue_script('gira-form', plugins_url('assets/form.js', PLUGIN_FILE), [], VERSION, true);

        ob_start();
        // صفحه‌سازها ممکن است شورت‌کد را پس از چاپ استایل‌های سربرگ اجرا کنند.
        if (did_action('wp_head') && !wp_style_is('gira-consult', 'done')) {
            wp_print_styles('gira-consult');
        }
        require dirname(__DIR__) . '/views/form.php';

        return (string) ob_get_clean();
    }
}