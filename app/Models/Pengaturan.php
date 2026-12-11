<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    use HasFactory;

    protected $table = 'tb_pengaturan';

    protected $primaryKey = 'id_pengaturan';

    protected $fillable = [
        'nama_aplikasi',
        'nama_desa',
        'kecamatan',
        'kabupaten',
        'nama_kepala_desa',
        'subjudul',
        'deskripsi_desa',
        'alamat_desa',
        'telepon_desa',
        'email_desa',
        'jam_pelayanan',
        'instagram_url',
        'facebook_url',
        'maps_url',
        'logo_path',
        'favicon_path',
        'icon_class',
        'warna_utama',
    ];

    public static function defaults(): array
    {
        return [
            'nama_aplikasi' => 'SIDKES',
            'nama_desa' => 'Kemurang Wetan',
            'kecamatan' => 'Tanjung',
            'kabupaten' => 'Brebes',
            'nama_kepala_desa' => '',
            'subjudul' =>
                'Sistem Informasi Data Terpadu Kesejahteraan Sosial',
            'deskripsi_desa' =>
                'Portal informasi dan pelayanan data kesejahteraan sosial Desa Kemurang Wetan.',
            'alamat_desa' => '',
            'telepon_desa' => '',
            'email_desa' => '',
            'jam_pelayanan' => 'Senin–Jumat, 08.00–15.00 WIB',
            'instagram_url' => '',
            'facebook_url' => '',
            'maps_url' => '',
            'icon_class' => 'bi-building',
            'warna_utama' => '#004D40',
        ];
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate(
            ['id_pengaturan' => 1],
            static::defaults()
        );
    }

    public function mapsLinkUrl(): ?string
    {
        $url = trim((string) ($this->maps_url ?? ''));

        if ($url === '') {
            return null;
        }

        // Admin may paste either a URL or the complete iframe code from
        // Google Maps > Share > Embed a map.
        if (preg_match('/<iframe[^>]+src=["\']([^"\']+)["\']/i', $url, $match)) {
            $url = html_entity_decode($match[1], ENT_QUOTES, 'UTF-8');
        }

        return filter_var($url, FILTER_VALIDATE_URL) ? $url : null;
    }

    public function mapsEmbedUrl(): ?string
    {
        $url = $this->mapsLinkUrl();

        if ($url === null) {
            return null;
        }

        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        $path = strtolower((string) parse_url($url, PHP_URL_PATH));

        // This is the URL Google officially generates for an iframe. Do not
        // iframe a normal /maps/place URL because Google rejects that page.
        if (str_contains($path, '/maps/embed')) {
            return $url;
        }

        // Keep compatibility with the older maps.google.com embed format.
        if (
            str_contains($host, 'maps.google.')
            && str_contains($path, '/maps')
            && str_contains($url, 'output=embed')
        ) {
            return $url;
        }

        // A normal Google Maps link cannot be placed in an iframe. Build a
        // safe, embeddable search URL from the address saved by the admin.
        $query = $this->mapsSearchQuery();

        if ($query === '') {
            return null;
        }

        return 'https://maps.google.com/maps?' . http_build_query(
            [
                'q' => $query,
                't' => '',
                'z' => 16,
                'ie' => 'UTF8',
                'iwloc' => '',
                'output' => 'embed',
            ],
            '',
            '&',
            PHP_QUERY_RFC3986
        );
    }

    public function mapsSearchQuery(): string
    {
        return implode(
            ', ',
            array_filter([
                trim((string) ($this->alamat_desa ?? '')),
                trim((string) ($this->nama_desa ?? '')),
                trim((string) ($this->kecamatan ?? '')),
                trim((string) ($this->kabupaten ?? '')),
                'Indonesia',
            ])
        );
    }
}
