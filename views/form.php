<?php
namespace GiraConsult;
defined('ABSPATH') || exit;
$icons = [
    'web' => 'M3 5h18v14H3z M3 9h18 M7 7h1 M10 7h1 M9 13l-2 2 2 2 M15 13l2 2-2 2',
    'social' => 'M8 11l8-5 M8 13l8 5 M8 12a3 3 0 1 1-6 0 3 3 0 1 1 6 0 M22 5a3 3 0 1 1-6 0 3 3 0 1 1 6 0 M22 19a3 3 0 1 1-6 0 3 3 0 1 1 6 0',
    'webinar' => 'M3 4h18v13H3z M10 8l5 2.5-5 2.5z M12 17v4 M8 21h8'
];
?>
<!doctype html>
<html dir="rtl" lang="fa">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if (!current_theme_supports('title-tag')) : ?>
        <title>درخواست مشاوره گیرا</title>
    <?php endif; ?>
    <?php wp_head(); ?>
</head>
<body class="gira">
<?php wp_body_open(); ?>
<header><b>گیرا<span>●</span></b> مارکتینگ</header>
<main>
    <section>
        <h1>برای رشد کسب‌وکارتان<br><em>از کجا شروع کنیم؟</em></h1>
        <p>خدمت مورد نظرتان را انتخاب کنید تا درباره نیازهای کسب‌وکارتان گفت‌وگو کنیم.</p>

        <?php foreach ($services as $key => $item) : ?>
            <a href="#consult" data-service="<?php echo esc_attr($key); ?>">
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

    <form id="consult" action="<?php echo esc_url(get_permalink() . '#consult'); ?>" method="post">
        <h2>درخواست مشاوره</h2>
        <p>اطلاعاتتان را وارد کنید تا با شما تماس بگیریم.</p>

        <?php if ($error) : ?>
            <div role="alert"><?php echo esc_html($error); ?></div>
        <?php elseif ($sent) : ?>
            <div role="status">درخواست شما با موفقیت ثبت شد.</div>
        <?php endif; ?>

        <?php wp_nonce_field('gira_send', 'gira_nonce'); ?>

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
        <button type="submit">ثبت درخواست مشاوره <span aria-hidden="true">←</span></button>
    </form>
</main>
<?php wp_footer(); ?>
</body>
</html>