<?php

namespace App\Support;

class LangInstruction
{
    /**
     * Returns a system-prompt instruction forcing the AI to answer in the user's language.
     * Falls back to Italian. Accepts a lang code or a User-like object with ->lang.
     */
    public static function for($langOrUser): string
    {
        $lang = is_object($langOrUser) ? ($langOrUser->lang ?? 'it') : ($langOrUser ?: 'it');
        $lang = in_array($lang, ['it', 'en', 'es'], true) ? $lang : 'it';

        return match ($lang) {
            'es' => "\n\nIMPORTANTE: Responde SIEMPRE en español, sin importar el idioma de los documentos, los nombres de archivo o la pregunta. Toda tu respuesta debe estar en español.",
            'en' => "\n\nIMPORTANT: Always respond in English, regardless of the language of the documents, file names, or the question. Your entire reply must be in English.",
            default => "\n\nIMPORTANTE: Rispondi SEMPRE in italiano.",
        };
    }
}
