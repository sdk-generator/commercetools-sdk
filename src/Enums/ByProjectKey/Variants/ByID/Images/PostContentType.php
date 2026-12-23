<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums\ByProjectKey\Variants\ByID\Images;

enum PostContentType: string
{
    case ImageJpeg = 'image/jpeg';
    case ImagePng = 'image/png';
    case ImageGif = 'image/gif';
}
