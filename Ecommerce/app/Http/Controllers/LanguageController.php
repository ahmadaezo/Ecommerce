<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    public function changeLanguage(Request $request)
    {
        $language = $request->input('language'); // اللغة المرسلة من المستخدم
        $supportedLanguages = ['en', 'ar']; // اللغات المدعومة

        // التحقق من أن اللغة مدعومة
        if (in_array($language, $supportedLanguages)) {
            Session::put('locale', $language); // حفظ اللغة في الجلسة
            App::setLocale($language); // تغيير لغة التطبيق
            return response()->json(['message' => 'Language changed successfully!']);
        }

        return response()->json(['error' => 'Language not supported!'], 400);
    }
    public function welcomeMessage()
    {
        $message = __('messages.welcome'); // ترجمة النص حسب اللغة الحالية
        $greeting = __('messages.greeting', ['name' => 'Ahmed']); // مع استبدال المعاملات

        return response()->json([
            'message' => $message,
            'greeting' => $greeting,
        ]);
    }
}
