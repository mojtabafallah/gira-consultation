<?php
namespace GiraConsult;
defined('ABSPATH') || exit;
?>
<div class="gira-consultation" dir="rtl" lang="fa">
<div class="gira-layout">
    <form class="gira-form" data-endpoint="<?php echo esc_url(admin_url('admin-ajax.php')); ?>" id="<?php echo esc_attr($id); ?>" action="#<?php echo esc_attr($id); ?>" method="post">
        <h3>درخواست مشاوره</h3>
        <p>خدمت موردنظرتان را انتخاب کنید و اطلاعات تماس را بنویسید.</p>
        <fieldset class="gira-services">
            <legend>انتخاب خدمت</legend>
            <div class="gira-cards">
                <?php foreach ($services as $key => $item) : ?>
                    <label class="gira-card">
                        <input type="radio" name="service" required value="<?php echo esc_attr($key); ?>"
                               <?php checked($values['service'], $key); ?>>
                        <span>
                            <strong><?php echo esc_html($item['title']); ?></strong>
                            <small><?php echo esc_html($item['description']); ?></small>
                        </span>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>
        <div class="gira-contact">
            <input type="hidden" name="gira_instance" value="<?php echo esc_attr($id); ?>">
            <input type="hidden" name="gira_nonce" value="<?php echo esc_attr(wp_create_nonce('gira_send_' . $id)); ?>">

            <label>
                نام و نام خانوادگی
                <input required name="fullname" autocomplete="name" maxlength="100"
                       value="<?php echo esc_attr($values['fullname']); ?>">
            </label>
            <label>
                شماره موبایل
                <input required name="mobile" type="tel" inputmode="numeric" dir="ltr" autocomplete="tel"
                       placeholder="09XXXXXXXXX" value="<?php echo esc_attr($values['mobile']); ?>">
            </label>
        </div>
        <label>
            توضیحات (اختیاری)
            <textarea name="details" maxlength="1500" rows="3"
                      placeholder="کمی درباره پروژه‌تان بنویسید…"><?php echo esc_textarea($values['details']); ?></textarea>
        </label>
        <div class="gira-message" aria-live="polite" tabindex="-1">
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