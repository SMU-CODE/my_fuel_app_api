<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Vonage\Client;
use Vonage\Client\Credentials\Basic;
use Vonage\SMS\Message\SMS;
use Exception;
use Illuminate\Support\Facades\Log;
// لا نحتاج إلى Vonage\SMS\Message\Message أو SentSMS هنا لأننا سنتعامل مع Collection والبيانات الخام
// ولكن إذا كنت تريد توجيه نوع current() بشكل صحيح، يمكنك إضافة:
// use Vonage\SMS\SentSMS; // إذا كنت تريد توجيه نوع current()

class SendVonageTestSms extends Command
{
    /**
     * اسم ووصف الأمر في سطر الأوامر.
     *
     * @var string
     */
    protected $signature = 'vonage:test-sms {phoneNumber} {--message=}';

    /**
     * وصف الأمر.
     *
     * @var string
     */
    protected $description = 'Sends a test SMS using Vonage (Nexmo) to a specified phone number.';

    /**
     * تنفيذ الأمر في الكونسول.
     */
    public function handle()
    {
        $phoneNumber = $this->argument('phoneNumber');
        $messageContent = $this->option('message') ?? 'رسالة اختبار من Laravel Vonage!';

        // تأكد من وجود مفاتيح API في ملف .env
        $apiKey = env('VONAGE_KEY');
        $apiSecret = env('VONAGE_SECRET');
        $fromNumber = env('VONAGE_SMS_FROM'); // رقم المرسل أو اسم العلامة التجارية

        if (empty($apiKey) || empty($apiSecret) || empty($fromNumber)) {
            $this->error('إعدادات Vonage API غير موجودة في ملف .env. يرجى التحقق من VONAGE_KEY، VONAGE_SECRET، و VONAGE_SMS_FROM.');
            return Command::FAILURE;
        }

        try {
            // تهيئة عميل Vonage
            $basic  = new Basic($apiKey, $apiSecret);
            $client = new Client($basic);

            // بناء رسالة SMS
            $message = new SMS($phoneNumber, $fromNumber, $messageContent);

            // إرسال الرسالة
            // $response هنا هو كائن Vonage\SMS\Collection
            $response = $client->sms()->send($message);

            // الحصول على كائن الرسالة الحالي (SentSMS)
            $currentSentSms = $response->current();

            $messageStatus = $currentSentSms->getStatus();
            $messageId = $currentSentSms->getMessageId();

            $errorText = 'N/A'; // قيمة افتراضية للخطأ

            // هذا هو التعديل الرئيسي: الوصول إلى البيانات الخام للرسالة عبر getAllMessagesRaw()
            // ثم البحث عن رسالة الخطأ داخلها.
            $allMessagesRawData = $response->getAllMessagesRaw(); // هذه الدالة موجودة في Collection
            
            // نفترض أننا نتعامل مع الرسالة الأولى في الاستجابة (عادةً ما تكون هناك رسالة واحدة فقط لطلب SMS واحد)
            if (isset($allMessagesRawData['messages']) && is_array($allMessagesRawData['messages']) && !empty($allMessagesRawData['messages'][0])) {
                $currentMessageRawData = $allMessagesRawData['messages'][0];
                if (isset($currentMessageRawData['error-text'])) {
                    $errorText = $currentMessageRawData['error-text'];
                } elseif (isset($currentMessageRawData['error_text'])) { // بعض الإصدارات قد تستخدم underscore
                    $errorText = $currentMessageRawData['error_text'];
                }
            }


            if ($messageStatus == 0) {
                $this->info("تم إرسال رسالة SMS الاختبارية بنجاح إلى: {$phoneNumber}");
                $this->info("معرف الرسالة (Message ID): " . $messageId);
                $this->info("حالة الرسالة (Status): " . $messageStatus);
                return Command::SUCCESS;
            } else {
                $this->error("فشل إرسال رسالة SMS الاختبارية إلى: {$phoneNumber}");
                $this->error("حالة الرسالة (Status): " . $messageStatus);
                $this->error("رسالة الخطأ (Error Text): " . $errorText);
                // تسجيل الخطأ الكامل للتصحيح
                Log::error("Vonage SMS Test Failed: Status " . $messageStatus . " - " . $errorText);
                return Command::FAILURE;
            }

        } catch (Exception $e) {
            $this->error("حدث خطأ غير متوقع أثناء إرسال رسالة SMS الاختبارية:");
            $this->error($e->getMessage());
            // تسجيل الخطأ الكامل للتصحيح
            Log::error("Vonage SMS Test Exception: " . $e->getMessage());
            Log::error($e->getTraceAsString());
            return Command::FAILURE;
        }
    }
}
