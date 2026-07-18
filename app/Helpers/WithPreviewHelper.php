<?php
// namespace App\Helpers;

// trait WithPreviewHelper
// {
//     public function getPreviewUrl($photo)
//     {
//         if (!$photo) {
//             return null;
//         }

//         try {
//             if (method_exists($photo, 'getRealPath') && $photo->getRealPath()) {
//                 $extension = $photo->getClientOriginalExtension();
//                 $data = file_get_contents($photo->getRealPath());

//                 return 'data:image/' . $extension . ';base64,' . base64_encode($data);
//             }
//         } catch (\Exception $e) {
//             return null;
//         }

//         return null;
//     }

//     public function imageView($image)
//     {
//         return $image ? $this->getPreviewUrl($image) : '';
//     }

// }



namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait WithPreviewHelper
{
    /**
     * توليد رابط معاينة آمن للملفات المرفوعة
     */
    public function getPreviewUrl($photo): ?string
    {
        if (!$photo) {
            return null;
        }

        if (is_string($photo)) {
            return Storage::url($photo);
        }

        if ($photo instanceof UploadedFile || method_exists($photo, 'temporaryUrl')) {
            try {
                if (method_exists($photo, 'temporaryUrl')) {
                    return $photo->temporaryUrl();
                }
                return 'data:image/' . $photo->guessExtension() . ';base64,' . base64_encode(file_get_contents($photo->getRealPath()));
            } catch (\Exception $e) {
                report($e);
                return null;
            }
        }

        return null;
    }

    /**
     * دالة مختصرة لعرض الصورة
     */
    public function imageView($image): string
    {
        return $this->getPreviewUrl($image) ?? '';
    }

    public function uploadImage($image, $path): ?string
    {
        if ($image) {
            return $image = $image->store($path, 'public');
        }

        return null;
    }

    public function deleteImage($imagePath): void
    {
        if ($imagePath && Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
        }
    }
}