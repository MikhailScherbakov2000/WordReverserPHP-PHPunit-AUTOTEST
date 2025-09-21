<?php
class WordReverser
{
    public static function reverseWords(string $text): string
    {
        $tokens = preg_split('/(\s+)/u', $text, -1, PREG_SPLIT_DELIM_CAPTURE);

        foreach ($tokens as &$token) {
            if (preg_match('/^\s*$/u', $token)) {
                continue;
            }
            $subtokens = preg_split("/([-‛’ʼ'])/u", $token, -1, PREG_SPLIT_DELIM_CAPTURE);
            foreach ($subtokens as &$subtoken) {
                if (preg_match("/^[-‛’ʼ']$/u", $subtoken)) {
                    continue;
                }
                $subtoken = self::reverseWordPreserveCaseAndPunctuation($subtoken);
            }
            $token = implode('', $subtokens);
        }

        return implode('', $tokens);
    }

    private static function reverseWordPreserveCaseAndPunctuation(string $word): string
    {
        $chars = preg_split('//u', $word, -1, PREG_SPLIT_NO_EMPTY);
        $letterPositions = [];
        $letters = [];

        foreach ($chars as $i => $char) {
            if (self::isLetter($char)) {
                $letterPositions[] = $i;
                $letters[] = $char;
            }
        }

        $letters = array_reverse($letters);

        foreach ($letterPositions as $k => $pos) {
            $origChar = $chars[$pos];
            $revChar = $letters[$k];

            if (self::isUpper($origChar)) {
                $chars[$pos] = mb_strtoupper($revChar);
            } else {
                $chars[$pos] = mb_strtolower($revChar);
            }
        }

        return implode('', $chars);
    }

    private static function isLetter(string $char): bool
    {
        return (bool)preg_match('/^\p{L}$/u', $char);
    }

    private static function isUpper(string $char): bool
    {
        return mb_strtoupper($char) === $char && mb_strtolower($char) !== $char;
    }
}
