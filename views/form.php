<?php
namespace GiraConsult;
defined('ABSPATH') || exit;
$icons = [
    'web' => 'M3 5h18v14H3z M3 9h18 M7 7h1 M10 7h1 M9 13l-2 2 2 2 M15 13l2 2-2 2',
    'social' => 'M8 11l8-5 M8 13l8 5 M8 12a3 3 0 1 1-6 0 3 3 0 1 1 6 0 M22 5a3 3 0 1 1-6 0 3 3 0 1 1 6 0 M22 19a3 3 0 1 1-6 0 3 3 0 1 1 6 0',
    'webinar' => 'M3 4h18v13H3z M10 8l5 2.5-5 2.5z M12 17v4 M8 21h8'
];
?>
<div class="gira-consultation" dir="rtl" lang="fa">
<header><b>گیرا<span>●</span></b> مارکتینگ</header>
<div class="gira-layout">
    <section>
        <h2>برای رشد کسب‌وکارتان<br><em>از کجا شروع کنیم؟</em></h2>
        <p>خدمت مورد نظرتان را انتخاب کنید تا درباره نیازهای کسب‌وکارتان گفت‌وگو کنیم.</p>

        <?php foreach ($services as $key => $item) : ?>
            <a href="#<?php echo esc_attr($id); ?>" data-service="<?php echo esc_attr($key); ?>">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="<?php echo esc_attr($icons[$key] ?? $icons['web']); ?>"/>
                </svg>
                <div>
                    <strong><?php echo esc_html($item['title']); ?></strong>
                    <small><?php echo esc_html($item['description']); ?></small>
                </div>
                <span aria-hidden="true">↙</span>
            </a>
        <?php endforeach; ?>
    </section>

    <form class="gira-form" data-endpoint="<?php echo esc_url(admin_url('admin-ajax.php')); ?>" id="<?php echo esc_attr($id); ?>" action="#<?php echo esc_attr($id); ?>" method="post">
        <h3>درخواست مشاوره</h3>
        <p>اطلاعاتتان را وارد کنید تا با شما تماس بگیریم.</p>


        <input type="hidden" name="gira_instance" value="<?php echo esc_attr($id); ?>">
        <input type="hidden" name="gira_nonce" value="<?php echo esc_attr(wp_create_nonce('gira_send_' . $id)); ?>">

        <label>
            نام و نام خانوادگی
            <input required name="fullname" autocomplete="name" maxlength="100"
                   value="<?php echo esc_attr($values['fullname']); ?>">
        </label>
        <label>
            شماره موبایل
            <input required name="mobile" type="tel" dir="ltr" autocomplete="tel"
                   placeholder="09XXXXXXXXX" value="<?php echo esc_attr($values['mobile']); ?>">
        </label>
        <label>
            نوع خدمت
            <select name="service" required>
                <option value="">انتخاب کنید</option>
                <?php foreach ($services as $key => $item) : ?>
                    <option value="<?php echo esc_attr($key); ?>" <?php selected($values['service'], $key); ?>>
                        <?php echo esc_html($item['title']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            توضیحات (اختیاری)
            <textarea name="details" maxlength="1500" rows="3"
                      placeholder="کمی درباره پروژه‌تان بنویسید…"><?php echo esc_textarea($values['details']); ?></textarea>
        </label>
        <div class="gira-message" aria-live="polite">
            <?php if ($error) : ?>
                <div role="alert"><?php echo esc_html($error); ?></div>
            <?php elseif ($sent) : ?>
                <div role="status">درخواست شما با موفقیت ثبت شد.</div>
            <?php endif; ?>
        </div>
        <button type="submit">ثبت درخواست مشاوره <span aria-hidden="true">←</span></button>
    </form>
</div>
</div>