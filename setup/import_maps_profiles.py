import json, re, unicodedata, urllib.request
from pathlib import Path

root = Path(__file__).resolve().parents[1]
records = json.loads((root/'database/maps_verified_profiles_20261121.json').read_text(encoding='utf-8-sig'))
def q(s):
    return "'" + str(s).replace('\\', '\\\\').replace("'", "''") + "'"
sql = ['SET NAMES utf8mb4;', 'USE vinhlong_hotel;', 'START TRANSACTION;']
added = []
for row in records:
    d, listing = row['detail'], row['listing']
    name = d.get('name', '')
    if not name or 'CŨ' in name or 'Cửu Long' in name: continue
    buttons = {b['id']: b.get('label','') for b in d.get('buttons',[])}
    address = buttons.get('address','').removeprefix('Địa chỉ: ').strip()
    if not address: continue
    rating = re.search(r'(\d,[0-9])\((\d+)\)', listing['text'])
    coords = re.search(r'!3d(-?[\d.]+)!4d(-?[\d.]+)', listing['url'])
    if not rating or not coords: continue
    phone = next((k.split('tel:',1)[1] for k in buttons if k.startswith('phone:tel:')), '')
    slug = 'maps-' + re.sub('[^a-z0-9]+','-',unicodedata.normalize('NFKD',name.replace('đ','d').replace('Đ','D')).encode('ascii','ignore').decode().lower()).strip('-')
    category = 4 if 'nghỉ' in name.lower() or 'motel' in name.lower() else 2 if 'homestay' in name.lower() else 3 if 'HOUSE' in name or 'Bungalow' in name else 1
    area_name = 'Phường Nguyệt Hóa' if 'Nguyệt Hóa' in address else 'Phường Trà Vinh'
    area = f"(SELECT id FROM khu_vuc WHERE ten={q(area_name)} AND tinh_id=(SELECT id FROM tinh WHERE ma_tinh='tra-vinh'))"
    url = listing['url']
    vals = [str(area),str(category),q(name),q(slug),q(address),q('Thông tin được đối chiếu trực tiếp với hồ sơ Google Maps. Liên hệ cơ sở để xác nhận giá và dịch vụ.'),q(phone),rating[1].replace(',','.'),rating[2],q(url),q('2026-11-21'),coords[1],coords[2],q('da_xac_minh'),q(url),'1',q('da_xac_minh'),q(url),q('2026-11-21')]
    sql.append('INSERT INTO khach_san (khu_vuc_id,loai_hinh_id,ten,slug,dia_chi,mo_ta,dien_thoai,google_rating,google_review_count,google_source_url,google_checked_at,lat,lon,toa_do_trang_thai,toa_do_nguon,hien_thi,thong_tin_trang_thai,thong_tin_nguon,thong_tin_xac_minh_luc) SELECT '+','.join(vals)+' WHERE NOT EXISTS (SELECT 1 FROM khach_san WHERE slug='+q(slug)+' OR google_source_url='+q(url)+');')
    sql.append('SET @hotel_id=(SELECT id FROM khach_san WHERE slug='+q(slug)+' LIMIT 1);')
    for needle in ['Wi-Fi miễn phí','Đỗ xe miễn phí','Bữa sáng','Hồ bơi','Điều hòa']:
        if needle not in listing['text']: continue
        amenity = {'Wi-Fi miễn phí':'WiFi miễn phí','Đỗ xe miễn phí':'Bãi đỗ xe','Bữa sáng':'Bữa sáng','Hồ bơi':'Hồ bơi','Điều hòa':'Điều hòa'}[needle]
        sql.append('INSERT IGNORE INTO khach_san_tien_ich (khach_san_id,tien_ich_id,trang_thai,nguon_xac_minh,xac_minh_luc) SELECT @hotel_id,id,\'da_xac_minh\','+q(url)+',NOW() FROM tien_ich WHERE ten='+q(amenity)+' AND @hotel_id IS NOT NULL;')
    if d.get('images'):
        target = root/'public/assets/images/hotels'/ (slug+'.jpg')
        target.parent.mkdir(parents=True, exist_ok=True)
        try:
            if not target.exists():
                urllib.request.urlretrieve(d['images'][0], target)
            sql.append('UPDATE khach_san SET hinh_chinh='+q('assets/images/hotels/'+target.name)+',hinh_chinh_nguon='+q(url)+',hinh_chinh_quyen='+q('Ảnh từ hồ sơ Google Maps theo yêu cầu chủ dự án; bản quyền thuộc tác giả ảnh, chưa xác nhận giấy phép mở.')+",hinh_chinh_trang_thai='da_xac_minh' WHERE id=@hotel_id;")
        except Exception as ex:
            print('Photo unavailable:', slug, type(ex).__name__)
    added.append(name)
sql.append('COMMIT;')
(root/'database/migrations/20261121_import_maps_profiles.sql').write_text('\n'.join(sql),encoding='utf-8')
print('\n'.join(added))
