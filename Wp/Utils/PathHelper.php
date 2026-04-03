<?php

namespace Ncc\Wp\Utils;

class PathHelper
{
    /**
     * Cắt bỏ host và các thư mục cha, chỉ giữ lại từ /uploads
     */
    public static function getRelativeUploadPath($fullUrl)
    {
        if (empty($fullUrl)) {
            return '/uploads/default.jpg';
        }

        // Tìm vị trí của chuỗi /uploads/
        $pos = strpos($fullUrl, '/uploads/');

        if ($pos !== false) {
            // Cắt lấy từ vị trí đó trở đi
            return substr($fullUrl, $pos);
        }

        return $fullUrl;
    }
}

// \Ncc\Wp\Utils\PathHelper::getRelativeUploadPath()