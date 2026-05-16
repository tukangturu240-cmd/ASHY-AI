<?php

namespace App\Services;

class AIService
{
    public function reply($message, $user)
    {
        $message = strtolower($message);

        // LIMIT FREE USER
        if ($user->plan === 'free' && $this->checkLimit($user)) {
            return "Limit chat kamu habis 😅 Upgrade ke Pro untuk unlimited AI.";
        }

        // AI LOGIC
        if (str_contains($message, 'laravel')) {
            return "Laravel adalah framework PHP modern 🚀";
        }

        if (str_contains($message, 'algoritma')) {
            return "Algoritma adalah langkah sistematis untuk menyelesaikan masalah 📘";
        }

        if (preg_match('/halo|hi|hello/', $message)) {
            return "Halo 👋 saya AI Study Assistant kamu!";
        }

        return "Menarik 🤔 coba jelaskan lebih detail ya.";
    }

    private function checkLimit($user)
    {
        return \App\Models\Chat::where('user_id', $user->id)->count() > 20;
    }
}