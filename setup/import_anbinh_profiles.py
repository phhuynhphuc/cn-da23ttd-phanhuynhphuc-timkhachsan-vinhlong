import json, re, unicodedata, urllib.request
from pathlib import Path
root = Path(__file__).resolve().parents[1]
records = json.loads((root/'database/anbinh_verified_profiles_20261121.json').read_text(encoding='utf-8-sig'))
def q(s): return "'"+str(s).replace('\\','\\\\').replace("'","''")+"'"
sql=['SET NAMES utf8mb4;', 'USE vinhlong_hotel;', 'START TRANSACTION;']
existing = {'Mekong Riverside Homestay an binh vinh long':'mekong-riverside-homestay','Khach san Minh Khue Vinh Long':'khach-san-minh-khue','Khach san Sai Gon Vinh Long':'khach-san-sai-gon-vinh-long','Phuoc Thanh IV Hotel Vinh Long':'khach-san-phuoc-thanh-iv'}
for row in records:
    d=row.get('detail') or {}; name=d.get('name',''); text=d.get('text',''); url=d.get('url','')
    rating=re.search(r'(\d[,.]\d)\s*\n?\s*\(([\d.,]+)\)',text)
    coord=re.findall(r'!3d(-?[\d.]+)!4d(-?[\d.]+)',url)
    buttons={b['id']:b.get('label','') for b in d.get('buttons',[])}
    address=buttons.get('address','').removeprefix('Địa chỉ: ').strip()
    if not rating or not coord or not address or name=='Kết quả': continue
    score=float(rating[1].replace(',','.')); count=int(re.sub(r'\D','',rating[2]))
    if score<3 or count<50: continue
    lat,lon=coord[-1]
    if not (10.0<float(lat)<10.4 and 105.8<float(lon)<106.3): continue
    area = 5 if row['query'].startswith('Coco') else 2
    phone=next((b.split('tel:')[1] for b in buttons if b.startswith('phone:tel:')),'')
    slug='maps-'+re.sub('[^a-z0-9]+','-',unicodedata.normalize('NFKD',name.replace('Đ','D').replace('đ','d')).encode('ascii','ignore').decode().lower()).strip('-')
    existing_slug=existing.get(row['query'])
    if existing_slug:
        sql.append('SET @hid=(SELECT id FROM khach_san WHERE slug='+q(existing_slug)+');')
    else:
        sql.append('INSERT INTO khach_san (khu_vuc_id,loai_hinh_id,ten,slug,dia_chi,mo_ta,dien_thoai,hien_thi,thong_tin_trang_thai,thong_tin_nguon,thong_tin_xac_minh_luc) SELECT '+str(area)+',2,'+','.join(map(q,[name,slug,address,'Thông tin đối chiếu từ hồ sơ Google Maps; liên hệ cơ sở để xác nhận giá và dịch vụ.',phone]))+",1,'da_xac_minh',"+q(url)+',NOW() WHERE NOT EXISTS (SELECT 1 FROM khach_san WHERE slug='+q(slug)+');')
        sql.append('SET @hid=(SELECT id FROM khach_san WHERE slug='+q(slug)+');')
    sql.append('UPDATE khach_san SET google_rating='+str(score)+',google_review_count='+str(count)+',google_source_url='+q(url)+',google_checked_at='+q('2026-11-21')+',lat='+lat+',lon='+lon+",toa_do_trang_thai='da_xac_minh',toa_do_nguon="+q(url)+' WHERE id=@hid;')
    if d.get('images') and not existing_slug:
        target=root/'public/assets/images/hotels'/(slug+'.jpg')
        try:
            if not target.exists(): urllib.request.urlretrieve(d['images'][0],target)
            sql.append('UPDATE khach_san SET hinh_chinh='+q('assets/images/hotels/'+target.name)+',hinh_chinh_nguon='+q(url)+',hinh_chinh_quyen='+q('Ảnh từ hồ sơ Maps theo yêu cầu chủ dự án; bản quyền thuộc tác giả ảnh, chưa xác nhận giấy phép mở.')+",hinh_chinh_trang_thai='da_xac_minh' WHERE id=@hid;")
        except Exception: pass
    print(name,score,count,lat,lon)
sql.append('COMMIT;')
(root/'database/migrations/20261121_anbinh_nearby_stays.sql').write_text('\n'.join(sql),encoding='utf-8')
