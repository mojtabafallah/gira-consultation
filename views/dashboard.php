<?php

namespace GiraConsult;

defined('ABSPATH') || exit;

$columns = ['نام', 'شماره تماس', 'خدمت', 'توضیحات', 'زمان ثبت', 'وضعیت', 'عملیات'];
?>
<div class="wrap gira-admin" dir="rtl">
    <h1>درخواست‌های مشاوره گیرا (<?php echo esc_html(number_format_i18n($count)); ?>)</h1>
    <p>برای نمایش فرم، این شورت‌کد را در برگه یا ویجت شورت‌کد المنتور قرار دهید
        <code dir="ltr">[gira_consultation]</code>
    </p>

    <div class="gira-table">
        <table class="widefat striped">
            <thead>
                <tr>
                    <?php foreach ($columns as $column) : ?>
                        <th scope="col"><?php echo esc_html($column); ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (!$rows) : ?>
                    <tr>
                        <td colspan="<?php echo count($columns); ?>">هنوز درخواستی ثبت نشده است.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($rows as $row) : ?>
                    <tr>
                        <td data-label="<?php echo esc_attr($columns[0]); ?>"><?php echo esc_html($row->fullname); ?></td>
                        <td data-label="<?php echo esc_attr($columns[1]); ?>"><bdi dir="ltr"><?php echo esc_html($row->mobile); ?></bdi></td>
                        <td data-label="<?php echo esc_attr($columns[2]); ?>"><?php echo esc_html($services[$row->service]['title'] ?? '—'); ?></td>
                        <td class="gira-details" data-label="<?php echo esc_attr($columns[3]); ?>"><?php echo esc_html($row->details); ?></td>
                        <td data-label="<?php echo esc_attr($columns[4]); ?>"><bdi dir="ltr"><?php echo esc_html($row->created); ?></bdi></td>
                        <td data-label="<?php echo esc_attr($columns[5]); ?>">
                            <strong class="<?php echo $row->followed ? 'is-followed' : 'is-new'; ?>">
                                <?php echo $row->followed ? 'پیگیری‌شده' : 'جدید'; ?>
                            </strong>
                        </td>
                        <td data-label="<?php echo esc_attr($columns[6]); ?>">
                            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                                <?php wp_nonce_field('gira_update_' . $row->id); ?>
                                <input type="hidden" name="action" value="gira_update">
                                <input type="hidden" name="request_id" value="<?php echo (int) $row->id; ?>">
                                <input type="hidden" name="paged" value="<?php echo (int) $page; ?>">
                                <input type="hidden" name="followed" value="<?php echo $row->followed ? 0 : 1; ?>">
                                <button type="submit" class="button">
                                    <?php echo $row->followed ? 'بازگشت به جدید' : 'ثبت پیگیری'; ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($pagination) : ?>
        <nav aria-label="صفحات درخواست‌ها"><?php echo wp_kses_post($pagination); ?></nav>
    <?php endif; ?>
</div>