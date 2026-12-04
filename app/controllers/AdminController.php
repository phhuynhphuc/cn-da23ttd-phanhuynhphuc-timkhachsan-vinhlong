<?php
declare(strict_types=1);

class AdminController
{
    public function index(): void {
        require_admin();
        $ksModel  = new KhachSanModel();
        $dgModel  = new DanhGiaModel();
        $ndModel  = new NguoiDungModel();
        $stats = [
            'khach_san'    => count($ksModel->tatCaChoAdmin()),
            'danh_gia_cho' => count(array_filter($dgModel->tatCaChoAdmin(), fn($r) => $r['trang_thai'] === 'cho_duyet')),
            'nguoi_dung'   => count($ndModel->tatCa()),
        ];
        $khachSan = array_slice($ksModel->tatCaChoAdmin(), 0, 10);
        $danhGia  = array_filter($dgModel->tatCaChoAdmin(), fn($r) => $r['trang_thai'] === 'cho_duyet');
        require APP . '/views/admin/dashboard.php';
    }

    public function hotels(): void {
        require_admin();
        $ksModel  = new KhachSanModel();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            $act = $_POST['act'] ?? '';

            if ($act === 'google_rating') {
                $id = (int)($_POST['id'] ?? 0);
                $hotel = $id > 0 ? $ksModel->timTheoId($id) : null;
                if (!$hotel) {
                    flash('error', 'Không tìm thấy cơ sở lưu trú.');
                    redirect('/index.php?page=admin_hotel');
                }
                if (isset($_POST['google_clear'])) {
                    $ksModel->capNhat($id, ['google_rating'=>null,'google_review_count'=>null,'google_source_url'=>null,'google_checked_at'=>null]);
                    flash('success', 'Đã gỡ điểm Google khỏi hồ sơ.');
                } else {
                    $score = is_string($_POST['google_rating'] ?? null) ? filter_var($_POST['google_rating'], FILTER_VALIDATE_FLOAT) : false;
                    $count = is_string($_POST['google_review_count'] ?? null) ? filter_var($_POST['google_review_count'], FILTER_VALIDATE_INT) : false;
                    $source = is_string($_POST['google_source_url'] ?? null) ? trim($_POST['google_source_url']) : '';
                    $dateInput = is_string($_POST['google_checked_at'] ?? null) ? $_POST['google_checked_at'] : '';
                    $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $dateInput);
                    $data = ['google_rating'=>$score,'google_review_count'=>$count,'google_source_url'=>$source,'google_checked_at'=>$date ? $date->format('Y-m-d H:i:s') : ''];
                    if (!$date || $date->format('Y-m-d\TH:i') !== $dateInput || !isset($_POST['google_identity_verified']) || !google_rating_is_verified($data)) {
                        flash('error', 'Cần điểm 1–5, số đánh giá lớn hơn 0, URL Google, thời điểm hợp lệ và xác nhận đã đối chiếu đúng cơ sở.');
                    } else {
                        $ksModel->capNhat($id, $data);
                        flash('success', 'Đã lưu điểm Google và thời điểm đối chiếu.');
                    }
                }
                redirect('/index.php?page=admin_hotel&edit=' . $id . '&panel=media');
            }

            if ($act === 'toggle') {
                $id = (int)($_POST['id'] ?? 0);
                $ht = (int)($_POST['hien_thi'] ?? 0);
                if ($id > 0) {
                    if ($ht) {
                        $ksModel->doiTrangThai($id, 0);
                    } else {
                        $hotel = $ksModel->timTheoId($id);
                        if (!$hotel) {
                            flash('error', 'Không tìm thấy khách sạn.');
                        } else {
                            $publishErrors = PublicationValidator::errors([
                                'ten' => $hotel['ten'] ?? '',
                                'dia_chi' => $hotel['dia_chi'] ?? '',
                                'khu_vuc_id' => $hotel['khu_vuc_id'] ?? 0,
                                'loai_hinh_id' => $hotel['loai_hinh_id'] ?? 0,
                                'gia_tu' => $hotel['gia_tu'] ?? 0,
                            ]);
                            if ($publishErrors) {
                                flash('error', 'Chưa thể công khai: ' . implode(', ', $publishErrors) . '.');
                            } elseif (!$ksModel->referencesActive((int)($hotel['khu_vuc_id'] ?? 0), (int)($hotel['loai_hinh_id'] ?? 0))) {
                                flash('error', 'Khu vực hoặc loại hình không hợp lệ hoặc đã ngừng hoạt động. Vui lòng chọn lại.');
                            } else {
                                $ksModel->doiTrangThai($id, 1);
                            }
                        }
                    }
                }
                redirect('/index.php?page=admin_hotel');
            }

            if ($act === 'photo_status') {
                $hotelId = (int)($_POST['id'] ?? 0);
                $photoId = (int)($_POST['photo_id'] ?? 0);
                $status = is_string($_POST['photo_status'] ?? null) ? $_POST['photo_status'] : '';
                $source = is_string($_POST['photo_source'] ?? null) ? trim($_POST['photo_source']) : '';
                $rights = is_string($_POST['photo_rights'] ?? null) ? trim($_POST['photo_rights']) : '';
                if ($hotelId > 0 && $photoId > 0 && in_array($status, ['chua_xac_minh', 'da_xac_minh', 'tu_choi'], true)) {
                    $ksModel->capNhatAnhProvenance($hotelId, $photoId, $status, $source, $rights);
                    flash('success', 'Đã cập nhật trạng thái ảnh.');
                }
                redirect('/index.php?page=admin_hotel&edit=' . $hotelId);
            }

            if ($act === 'photo_add') {
                $hotelId = (int)($_POST['id'] ?? 0);
                $path = is_string($_POST['photo_path'] ?? null) ? trim($_POST['photo_path']) : '';
                $alt = is_string($_POST['photo_alt'] ?? null) ? trim($_POST['photo_alt']) : '';
                $source = is_string($_POST['photo_source'] ?? null) ? trim($_POST['photo_source']) : '';
                $rights = is_string($_POST['photo_rights'] ?? null) ? trim($_POST['photo_rights']) : '';
                $validUrl = safe_web_url($path) !== null;
                $validLocal = preg_match('#^(?!/)(?:[a-zA-Z0-9_-]+/)*[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$#i', $path) === 1;
                if ($hotelId > 0 && ($validUrl || $validLocal)) {
                    $ksModel->themAnh($hotelId, $path, $alt, $source, $rights);
                    flash('success', 'Đã thêm ảnh ở trạng thái chờ xác minh.');
                } else {
                    flash('error', 'Đường dẫn ảnh không hợp lệ.');
                }
                redirect('/index.php?page=admin_hotel&edit=' . $hotelId);
            }

            if (in_array($act, ['them', 'capnhat'], true)) {
                $id     = (int)($_POST['id'] ?? 0);
                $ten    = is_string($_POST['ten'] ?? null) ? trim($_POST['ten']) : '';
                if ($act === 'them') {
                    $slug = $ksModel->taoSlugDuyNhat($ten);
                } else {
                    $existing = $ksModel->timTheoId((int)($_POST['id'] ?? 0));
                    $slug = !empty($existing['slug']) ? $existing['slug'] : $ksModel->taoSlugDuyNhat($ten, (int)($_POST['id'] ?? 0));
                }
                $kvId   = (int)($_POST['khu_vuc_id'] ?? 0);
                $lhId   = (int)($_POST['loai_hinh_id'] ?? 0);
                $gia    = max(0, (int)($_POST['gia_tu'] ?? 0));
                $sao    = max(0, min(5, (int)($_POST['so_sao'] ?? 0)));
                $diaChi = trim($_POST['dia_chi'] ?? '');
                $publish = isset($_POST['hien_thi']);
                $publishErrors = [];
                if ($publish) {
                    $publishErrors = PublicationValidator::errors([
                        'ten' => $ten,
                        'dia_chi' => $diaChi,
                        'khu_vuc_id' => $kvId,
                        'loai_hinh_id' => $lhId,
                        'gia_tu' => $gia,
                    ]);
                }
                $latInput = trim($_POST['lat'] ?? '');
                $lonInput = trim($_POST['lon'] ?? '');
                $latValid = $latInput === '' || is_numeric($latInput);
                $lonValid = $lonInput === '' || is_numeric($lonInput);
                $lat    = $latInput === '' ? null : ($latValid ? valid_coord((float)$latInput, -90, 90) : null);
                $lon    = $lonInput === '' ? null : ($lonValid ? valid_coord((float)$lonInput, -180, 180) : null);
                $websiteInput = trim($_POST['website'] ?? '');
                $website = safe_web_url($websiteInput);
                $hinhRaw = trim($_POST['hinh_chinh'] ?? '');
                $hinh    = null;
                if ($hinhRaw !== '') {
                    $imageUrl = filter_var($hinhRaw, FILTER_VALIDATE_URL);
                    $imageScheme = $imageUrl ? strtolower((string)parse_url($hinhRaw, PHP_URL_SCHEME)) : '';
                    if (($imageUrl && in_array($imageScheme, ['http', 'https'], true)) || (!$imageUrl && preg_match('#^(?!/)(?:[a-zA-Z0-9_-]+/)*[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$#i', $hinhRaw))) {
                        $hinh = $hinhRaw;
                    }
                }

                $infoSource = is_string($_POST['thong_tin_nguon'] ?? null) ? trim($_POST['thong_tin_nguon']) : '';
                $priceSource = is_string($_POST['gia_nguon'] ?? null) ? trim($_POST['gia_nguon']) : '';
                $photoSource = is_string($_POST['hinh_chinh_nguon'] ?? null) ? trim($_POST['hinh_chinh_nguon']) : '';
                $photoRights = is_string($_POST['hinh_chinh_quyen'] ?? null) ? trim($_POST['hinh_chinh_quyen']) : '';
                $coordinateSource = is_string($_POST['toa_do_nguon'] ?? null) ? trim($_POST['toa_do_nguon']) : '';
                $infoVerified = isset($_POST['thong_tin_da_xac_minh']);
                $priceVerified = isset($_POST['gia_da_xac_minh']);
                $photoVerified = isset($_POST['hinh_chinh_da_xac_minh']);
                $coordinatesVerified = isset($_POST['toa_do_da_xac_minh']);
                $infoSources = array_filter(array_map('trim', explode('|', $infoSource)));
                $infoSourcesValid = count($infoSources) > 0 && count(array_filter($infoSources, fn($url) => safe_web_url($url) !== null)) === count($infoSources);
                $priceSourceValid = safe_web_url($priceSource) !== null;
                $photoSourceValid = safe_web_url($photoSource) !== null;

                if (!$ten || !$kvId || !$lhId) {
                    flash('error', 'Vui lòng điền đầy đủ thông tin bắt buộc.');
                } elseif (!$ksModel->referencesActive($kvId, $lhId)) {
                    flash('error', 'Khu vực hoặc loại hình không hợp lệ hoặc đã ngừng hoạt động. Vui lòng chọn lại.');
                } elseif ($publishErrors) {
                    flash('error', 'Chưa thể công khai: ' . implode(', ', $publishErrors) . '. Bạn vẫn có thể lưu cơ sở ở trạng thái ẩn.');
                } elseif ($websiteInput !== '' && $website === null) {
                    flash('error', 'Website phải là URL hợp lệ bắt đầu bằng http:// hoặc https://.');
                } elseif (!$latValid || !$lonValid || ($latInput !== '' && $lat === null) || ($lonInput !== '' && $lon === null)) {
                    flash('error', 'Vĩ độ và kinh độ phải là số nằm trong phạm vi hợp lệ.');
                } elseif ($hinhRaw !== '' && $hinh === null) {
                    flash('error', 'Đường dẫn ảnh chính không hợp lệ.');
                } elseif ($infoVerified && !$infoSourcesValid) {
                    flash('error', 'Muốn xác minh hồ sơ, hãy nhập ít nhất một URL nguồn hợp lệ.');
                } elseif ($priceVerified && ($gia <= 0 || !$priceSourceValid)) {
                    flash('error', 'Muốn xác minh giá, hãy nhập giá lớn hơn 0 và URL nguồn hợp lệ.');
                } elseif ($photoVerified && (!$photoSourceValid || trim($photoRights) === '' || $hinh === null)) {
                    flash('error', 'Muốn xác minh ảnh chính, hãy nhập ảnh, URL nguồn và quyền sử dụng.');
                } elseif ($coordinatesVerified && ((!$lat || !$lon) || safe_web_url($coordinateSource) === null)) {
                    flash('error', 'Muốn xác minh tọa độ, hãy nhập cả hai tọa độ và URL nguồn hợp lệ.');
                } else {
                    $data = [
                        'khu_vuc_id'   => $kvId,
                        'loai_hinh_id' => $lhId,
                        'ten'          => $ten,
                        'slug'         => $slug,
                        'dia_chi'      => $diaChi,
                        'mo_ta'        => trim($_POST['mo_ta'] ?? ''),
                        'gia_tu'       => $gia,
                        'gia_trang_thai' => $priceVerified ? 'da_xac_minh' : 'chua_xac_minh',
                        'gia_nguon' => $priceVerified ? $priceSource : null,
                        'gia_cap_nhat_luc' => $priceVerified ? date('Y-m-d H:i:s') : null,
                        'so_sao'       => $sao,
                        'lat'          => $lat,
                        'lon'          => $lon,
                        'toa_do_trang_thai' => $coordinatesVerified ? 'da_xac_minh' : 'chua_xac_minh',
                        'toa_do_nguon' => $coordinatesVerified ? $coordinateSource : null,
                        'hinh_chinh'   => $hinh,
                        'hinh_chinh_nguon' => $photoSource ?: null,
                        'hinh_chinh_quyen' => $photoRights ?: null,
                        'hinh_chinh_trang_thai' => $photoVerified ? 'da_xac_minh' : 'chua_xac_minh',
                        'thong_tin_trang_thai' => $infoVerified ? 'da_xac_minh' : 'chua_xac_minh',
                        'thong_tin_nguon' => $infoVerified ? implode(' | ', $infoSources) : null,
                        'thong_tin_xac_minh_luc' => $infoVerified ? date('Y-m-d H:i:s') : null,
                        'email'        => trim($_POST['email'] ?? '') ?: null,
                        'dien_thoai'   => trim($_POST['dien_thoai'] ?? '') ?: null,
                        'website'      => $website,
                        'hien_thi'     => isset($_POST['hien_thi']) ? 1 : 0,
                    ];
                    $ids = array_values(array_unique(array_filter(array_map('intval', (array)($_POST['tien_ich'] ?? [])), fn($value) => $value > 0)));
                    $verifiedAmenities = array_values(array_unique(array_filter(array_map('intval', (array)($_POST['tien_ich_da_xac_minh'] ?? [])), fn($value) => $value > 0)));
                    $amenitySource = is_string($_POST['tien_ich_nguon'] ?? null) ? trim($_POST['tien_ich_nguon']) : '';
                    $existingVerifiedIds = $id > 0 ? array_map('intval', array_column($ksModel->tienIch($id), 'id')) : [];
                    $newVerifiedIds = array_diff($verifiedAmenities, $existingVerifiedIds);
                    if (($newVerifiedIds || $amenitySource !== '') && $verifiedAmenities && safe_web_url($amenitySource) === null) {
                        flash('error', 'Muốn xác minh tiện ích, hãy nhập URL nguồn hợp lệ.');
                        redirect('/index.php?page=admin_hotel' . ($id > 0 ? '&edit=' . $id : ''));
                    }
                    try {
                        if ($act === 'them') {
                            $ksModel->luuKhachSanVaTienIch(null, $data, $ids, $verifiedAmenities, $amenitySource ?: null);
                            flash('success', 'Đã thêm khách sạn.');
                        } elseif ($id > 0) {
                            $ksModel->luuKhachSanVaTienIch($id, $data, $ids, $verifiedAmenities, $amenitySource ?: null);
                            flash('success', 'Đã cập nhật.');
                        }
                    } catch (Throwable $e) {
                        error_log(sprintf(
                            '[AdminController::hotels] Save failed (operation=%s, hotel_id=%d, exception=%s)',
                            $act === 'them' ? 'create' : 'update',
                            $id,
                            get_class($e)
                        ));
                        flash('error', 'Không thể lưu khách sạn. Vui lòng thử lại.');
                    }
                }
                redirect('/index.php?page=admin_hotel');
            }
        }

        $tatCa = $ksModel->tatCaChoAdmin();
        $tongSo = count($tatCa);
        $moiTrang = 15;
        $tongTrang = (int)ceil($tongSo / $moiTrang);
        $trang = max(1, min((int)($_GET['trang'] ?? 1), max(1, $tongTrang)));
        $khachSan = array_slice($tatCa, ($trang - 1) * $moiTrang, $moiTrang);

        $khuVuc   = $ksModel->danhSachKhuVuc();
        $loaiHinh = $ksModel->danhSachLoaiHinh();
        $tienIch  = $ksModel->danhSachTienIchAdmin();
        $editId   = (int)($_GET['edit'] ?? 0);
        $editData = $editId ? $ksModel->timTheoId($editId) : null;
        $editTienIchRows = $editId ? $ksModel->tienIchChoAdmin($editId) : [];
        $editTienIch = array_map('intval', array_column($editTienIchRows, 'id'));
        $editTienIchVerified = [];
        if ($editId) {
            foreach ($editTienIchRows as $row) {
                if ($row['trang_thai'] === 'da_xac_minh') $editTienIchVerified[] = (int)$row['id'];
            }
        }
        $editGallery = $editId ? $ksModel->hinhAnhChoAdmin($editId) : [];
        require APP . '/views/admin/hotels.php';
    }

    public function users(): void {
        require_admin();
        $ndModel = new NguoiDungModel();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            if (($_POST['action'] ?? '') === 'create_admin') {
                $name = trim((string)($_POST['ho_ten'] ?? ''));
                $email = trim((string)($_POST['email'] ?? ''));
                $password = (string)($_POST['mat_khau'] ?? '');
                if ($name === '' || mb_strlen($name) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255 || mb_strlen($password) < 8 || strlen($password) > 72 || str_contains($password, "\0")) {
                    flash('error', 'Nhập tên, email hợp lệ và mật khẩu ít nhất 8 ký tự.');
                } elseif ($ndModel->timTheoEmail($email)) {
                    flash('error', 'Email này đã được sử dụng.');
                } else {
                    $ndModel->taoQuanTri($name, $email, $password);
                    flash('success', 'Đã tạo tài khoản quản trị viên.');
                }
                redirect('/index.php?page=admin_users');
            }
            $id = is_string($_POST['id'] ?? null) ? filter_var($_POST['id'], FILTER_VALIDATE_INT) : false;
            $action = $_POST['action'] ?? 'toggle';
            try {
                if (!$id || $id < 1 || !is_string($action)) throw new DomainException('Thông tin người dùng không hợp lệ.');
                if ($action === 'delete' && ($_POST['confirm_delete'] ?? '') !== '1') {
                    throw new DomainException('Vui lòng xác nhận xóa tài khoản.');
                }
                $ndModel->quanLyTaiKhoan((int)(auth()['id'] ?? 0), $id, $action);
                flash('success', $action === 'delete'
                    ? 'Đã xóa tài khoản và thu hồi phiên đăng nhập. Đặt phòng, đánh giá và lịch sử được giữ nguyên.'
                    : 'Đã cập nhật trạng thái tài khoản.');
            } catch (DomainException $error) {
                flash('error', $error->getMessage());
            } catch (Throwable $error) {
                error_log('[AdminController::users] Account update failed: ' . get_class($error));
                flash('error', 'Chưa thể cập nhật tài khoản. Vui lòng thử lại hoặc liên hệ quản trị hệ thống.');
            }
            redirect('/index.php?page=admin_users');
        }

        $nguoiDung = $ndModel->tatCa();
        require APP . '/views/admin/users.php';
    }

    public function reviews(): void {
        require_admin();
        $dgModel = new DanhGiaModel();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            $id  = (int)($_POST['id'] ?? 0);
            $act = $_POST['act'] ?? '';
            if ($id > 0) {
                if ($act === 'duyet')   $dgModel->doiTrangThai($id, 'da_duyet');
                elseif ($act === 'an')  $dgModel->doiTrangThai($id, 'an');
                elseif ($act === 'xoa') $dgModel->xoa($id);
            }
            redirect('/index.php?page=admin_reviews');
        }

        $danhGia = $dgModel->tatCaChoAdmin();
        require APP . '/views/admin/reviews.php';
    }
}
