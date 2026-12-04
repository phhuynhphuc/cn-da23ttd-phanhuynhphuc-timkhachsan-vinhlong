<?php
declare(strict_types=1);

class HomeController
{
    public function index(): void {
        $destinations = DestinationCatalog::all();
        $selectedPlace = $destinations['an-binh'];
        $nearbyHotels = $this->nearbyHotels($selectedPlace);
        require APP . '/views/home/index.php';
    }

    public function explore(): void {
        $destinations = DestinationCatalog::all();
        $id = $_GET['diem_den'] ?? 'an-binh';
        $selectedPlace = is_string($id) ? DestinationCatalog::find($id) : null;
        if (!$selectedPlace) {
            http_response_code(404);
            require APP . '/views/errors/404.php';
            return;
        }
        $isHotelMap = ($_GET['lop'] ?? '') === 'khach-san';
        $nearbyHotels = $this->nearbyHotels($selectedPlace);
        if (($_GET['fragment'] ?? '') === 'destination') {
            require APP . '/views/home/_explore_content.php';
            return;
        }
        require APP . '/views/home/explore.php';
    }

    private function nearbyHotels(array $place): array {
        $model = new KhachSanModel();
        if (isset($place['lat'], $place['lon'])) {
            return $model->danhSach(['near_lat'=>$place['lat'], 'near_lon'=>$place['lon'], 'radius_km'=>30], 1, 6);
        }
        $regionIds = DestinationCatalog::areaIds($place, $model->danhSachKhuVuc());
        return $regionIds ? $model->danhSach(['khu_vuc_ids'=>$regionIds], 1, 6) : [];
    }
}
