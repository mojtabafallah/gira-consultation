<?php

namespace GiraConsult;

defined('ABSPATH') || exit;

final class AdminController
{
    private const CAPABILITY = 'manage_options';
    private const SLUG = 'gira-consult';
    private const PER_PAGE = 20;

    private RequestManager $requests;
    private array $services;

    public function __construct(RequestManager $requests, array $services)
    {
        $this->requests = $requests;
        $this->services = $services;
    }

    public function register(): void
    {
        add_action('admin_menu', [$this, 'addMenu']);
        add_action('admin_post_gira_update', [$this, 'changeStatus']);
        add_action('admin_post_nopriv_gira_update', [$this, 'changeStatus']);
    }

    public function addMenu(): void
    {
        $screen = add_menu_page(
            'درخواست‌های مشاوره',
            'مشاوره گیرا',
            self::CAPABILITY,
            self::SLUG,
            [$this, 'dashboard'],
            'dashicons-format-chat'
        );

        // استایل جدول فقط در صفحه همین افزونه بارگذاری می‌شود.
        add_action("admin_print_styles-$screen", static function (): void {
            wp_enqueue_style('gira-admin', plugins_url('assets/admin.css', PLUGIN_FILE), [], VERSION);
        });
    }

    public function dashboard(): void
    {
        $this->authorize();

        $count = $this->requests->count();
        $pages = max(1, (int) ceil($count / self::PER_PAGE));
        $page = min($pages, max(1, absint($_GET['paged'] ?? 1)));
        $rows = $this->requests->latest(self::PER_PAGE, ($page - 1) * self::PER_PAGE);
        $services = $this->services;
        $formUrl = get_permalink((int) get_option(PAGE_OPTION));
        $pagination = paginate_links([
            'base'    => $this->url() . '&paged=%#%',
            'format'  => '',
            'current' => $page,
            'total'   => $pages,
        ]);

        require dirname(__DIR__) . '/views/dashboard.php';
    }

    public function changeStatus(): void
    {
        // دسترسی باید در خود مسیر تغییر وضعیت هم بررسی شود.
        $this->authorize();

        $id = filter_var($_POST['request_id'] ?? null, FILTER_VALIDATE_INT);
        $status = $_POST['followed'] ?? null;
        if ($id < 1 || !in_array($status, ['0', '1'], true)) {
            wp_die('اطلاعات نامعتبر است.', '', ['response' => 400]);
        }

        check_admin_referer('gira_update_' . $id);
        if (!$this->requests->setFollowed($id, $status === '1')) {
            wp_die('خطا در ذخیره وضعیت', '', ['response' => 500]);
        }

        $page = max(1, absint($_POST['paged'] ?? 1));
        wp_safe_redirect(add_query_arg('paged', $page, $this->url()), 303);
        exit;
    }

    private function url(): string
    {
        return admin_url('admin.php?page=' . self::SLUG);
    }

    private function authorize(): void
    {
        if (!current_user_can(self::CAPABILITY)) {
            wp_die('دسترسی به درخواست‌های مشاوره فقط برای مدیر مجاز است.', 'دسترسی غیرمجاز', [
                'response' => 403,
            ]);
        }
    }
}