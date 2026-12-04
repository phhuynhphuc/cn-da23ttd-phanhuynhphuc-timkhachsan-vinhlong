import json, re, unicodedata
from pathlib import Path

root = Path('.')
records = json.loads((root / 'database/bentre_verified_profiles_20261121.json').read_text(encoding='utf-8'))

def q(s):
    if s is None:
        return 'NULL'
    s_clean = str(s).replace('\\', '\\\\').replace("'", "''")
    return f"'{s_clean}'"

sql = [
    'SET NAMES utf8mb4;',
    'USE vinhlong_hotel;',
    'START TRANSACTION;'
]

for row in records:
    name = row['name'].strip()
    address = row.get('address') or 'Bến Tre, Việt Nam'
    phone = row.get('phone') or ''
    rating = str(row['rating'])
    review_count = str(row['reviews'])
    lat = str(row['lat'])
    lon = str(row['lon'])
    url = row.get('url') or ''
    local_img = row.get('local_image')

    slug = 'maps-' + re.sub('[^a-z0-9]+', '-', unicodedata.normalize('NFKD', name.replace('đ','d').replace('Đ','D')).encode('ascii', 'ignore').decode().lower()).strip('-')

    low_name = name.lower()
    if 'homestay' in low_name or 'lodge' in low_name:
        category = 2
    elif 'resort' in low_name or 'retreat' in low_name:
        category = 3
    elif 'nhà nghỉ' in low_name or 'motel' in low_name:
        category = 4
    else:
        category = 1

    if 'An Hội' in address:
        area_name = 'Phường An Hội'
    else:
        area_name = 'Phường Bến Tre'

    desc = f"Cơ sở lưu trú tại {address}. Được kiểm tra và đối chiếu trực tiếp từ hồ sơ Google Maps (điểm đánh giá {rating}/5 từ {review_count} lượt nhận xét)."

    vals = [
        f"(SELECT id FROM khu_vuc WHERE ten={q(area_name)} AND tinh_id=(SELECT id FROM tinh WHERE ma_tinh='ben-tre'))",
        str(category),
        q(name),
        q(slug),
        q(address),
        q(desc),
        q(phone),
        rating,
        review_count,
        q(url),
        q('2026-11-21'),
        lat,
        lon,
        q('da_xac_minh'),
        q(url),
        '1',
        q('da_xac_minh'),
        q(url),
        q('2026-11-21')
    ]

    cols = 'khu_vuc_id,loai_hinh_id,ten,slug,dia_chi,mo_ta,dien_thoai,google_rating,google_review_count,google_source_url,google_checked_at,lat,lon,toa_do_trang_thai,toa_do_nguon,hien_thi,thong_tin_trang_thai,thong_tin_nguon,thong_tin_xac_minh_luc'

    sql.append(f"INSERT INTO khach_san ({cols}) SELECT " + ','.join(vals) + f" WHERE NOT EXISTS (SELECT 1 FROM khach_san WHERE slug={q(slug)} OR google_source_url={q(url)});")
    sql.append(f"SET @hotel_id=(SELECT id FROM khach_san WHERE slug={q(slug)} LIMIT 1);")

    if local_img:
        rights = 'Ảnh từ hồ sơ Google Maps theo yêu cầu người dùng; bản quyền thuộc tác giả ảnh.'
        sql.append(f"UPDATE khach_san SET hinh_chinh={q(local_img)}, hinh_chinh_nguon={q(url)}, hinh_chinh_quyen={q(rights)}, hinh_chinh_trang_thai='da_xac_minh' WHERE id=@hotel_id;")



sql.append('COMMIT;')

migration_file = root / 'database/migrations/20261121_import_bentre_hotels.sql'
migration_file.write_text('\n'.join(sql), encoding='utf-8')
print(f'Wrote migration script to {migration_file}')
