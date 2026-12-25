<?php
namespace GiraConsult;
defined('ABSPATH') || exit;
?>
<div class="gira-consultation" dir="rtl" lang="fa">
<div class="gira-layout">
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