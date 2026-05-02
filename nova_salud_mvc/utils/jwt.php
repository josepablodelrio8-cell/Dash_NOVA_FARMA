<?php
require_once __DIR__ . '/../config/config.php';
class JWT {
    public static function generar(array $payload): string {
        $h = self::b64(json_encode(['alg'=>'HS256','typ'=>'JWT']));
        $payload['iat'] = time(); $payload['exp'] = time() + JWT_EXPIRY;
        $p = self::b64(json_encode($payload));
        $f = self::b64(hash_hmac('sha256', "$h.$p", JWT_SECRET, true));
        return "$h.$p.$f";
    }
    public static function verificar(string $token): array|false {
        $parts = explode('.', $token);
        if (count($parts) !== 3) return false;
        [$h,$p,$f] = $parts;
        if (!hash_equals(self::b64(hash_hmac('sha256',"$h.$p",JWT_SECRET,true)),$f)) return false;
        $data = json_decode(base64_decode(strtr($p,'-_','+/')),true);
        return (!$data || $data['exp'] < time()) ? false : $data;
    }
    private static function b64(string $d): string {
        return rtrim(strtr(base64_encode($d),'+/','-_'),'=');
    }
}
