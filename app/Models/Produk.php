<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id_produk';
    protected $fillable = ['gambar', 'nama_produk', 'kategori', 'harga', 'stok'];

    /** @var array<string, int|false> */
    private static array $mtimeCache = [];

    /**
     * URL gambar fallback (jpg/png) dengan cache-busting berdasarkan waktu ubah file.
     */
    public function imageUrl(bool $thumb = false): string
    {
        $file = basename((string) $this->gambar);
        if ($file === '') {
            return '';
        }

        if ($thumb) {
            $thumbRel = 'assets/images/thumbs/' . $file;
            if (($mtime = self::fileMtime($thumbRel)) !== false) {
                return asset($thumbRel) . '?v=' . $mtime;
            }
        }

        $rel = 'assets/images/' . $file;
        $mtime = self::fileMtime($rel);

        return asset($rel) . ($mtime !== false ? '?v=' . $mtime : '');
    }

    public function webpUrl(bool $thumb = false): ?string
    {
        $file = basename((string) $this->gambar);
        if ($file === '') {
            return null;
        }

        $baseName = pathinfo($file, PATHINFO_FILENAME);
        $rel = ($thumb ? 'assets/images/thumbs/' : 'assets/images/') . $baseName . '.webp';
        $mtime = self::fileMtime($rel);

        return $mtime !== false ? asset($rel) . '?v=' . $mtime : null;
    }

    private static function fileMtime(string $relativePath): int|false
    {
        if (! array_key_exists($relativePath, self::$mtimeCache)) {
            $fullPath = public_path($relativePath);
            self::$mtimeCache[$relativePath] = is_file($fullPath) ? (filemtime($fullPath) ?: false) : false;
        }

        return self::$mtimeCache[$relativePath];
    }
}