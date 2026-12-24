<?php

namespace GiraConsult;

defined('ABSPATH') || exit;

final class RequestValidator
{
    private array $serviceKeys;

    public function __construct(array $serviceKeys)
    {
        $this->serviceKeys = $serviceKeys;
    }

    /** ورودی پیش از اعتبارسنجی به قالب یکسان برای ذخیره‌سازی تبدیل می‌شود. */
    public function normalize(array $input): array
    {
        $input = array_filter($input, 'is_string');
        $digits = array_combine(
            preg_split('//u', '۰۱۲۳۴۵۶۷۸۹٠١٢٣٤٥٦٧٨٩', -1, PREG_SPLIT_NO_EMPTY),
            str_split('01234567890123456789')
        );

        return [
            'fullname' => sanitize_text_field($input['fullname'] ?? ''),
            'mobile'   => strtr(trim($input['mobile'] ?? ''), $digits),
            'service'  => $input['service'] ?? '',
            'details'  => sanitize_textarea_field($input['details'] ?? ''),
        ];
    }

    /** در صورت معتبر بودن همه فیلدها مقدار null برمی‌گردد. */
    public function firstError(array $data): ?string
    {
        if (!preg_match('/^(?=.*\p{L}).{2,100}$/uD', $data['fullname'])) {
            return 'نام را بین ۲ تا ۱۰۰ نویسه و شامل حداقل یک حرف وارد کنید.';
        }

        if (!preg_match('/^09[0-9]{9}$/D', $data['mobile'])) {
            return 'شماره موبایل باید ۱۱ رقم باشد و با ۰۹ شروع شود.';
        }

        if (!in_array($data['service'], $this->serviceKeys, true)) {
            return 'یکی از خدمات را انتخاب کنید.';
        }

        if (!preg_match('/^.{0,1500}$/usD', $data['details'])) {
            return 'توضیحات حداکثر ۱۵۰۰ نویسه باشد.';
        }

        return null;
    }
}