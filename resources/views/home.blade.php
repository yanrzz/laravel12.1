@extends('layouts.master')
@section('konten')
<div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=2070&auto=format&fit=crop" class="d-block w-100" style="height: 350px; object-fit: cover; object-position: center;"  alt="...">
    </div>
    <div class="carousel-item">
      <img src="https://images.unsplash.com/photo-1552346154-21d32810aba3?q=80&w=2070&auto=format&fit=crop" class="d-block w-100" style="height: 350px; object-fit: cover; object-position: center;" alt="...">
    </div>
    <div class="carousel-item">
      <img src="https://images.unsplash.com/photo-1584302179602-e4c3d3fd629d?q=80&w=2070&auto=format&fit=crop" class="d-block w-100" style="height: 350px; object-fit: cover; object-position: center;" alt="...">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div><br>
<p style="text-align: center; font-size: 20px;"><b>Sepatu</b></p>
<div class="container mt-4">
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card h-100">
            <img src="https://www.footlocker.id/media/catalog/product/cache/f57d6f7ebc711fc328170f0ddc174b08/0/1/01-NIKE-FFSSBNIK5-NIKFV5948101-White.jpg" class="card-img-top" alt="...">
            <div class="card-body">
            <h5 class="card-title">Nike Air</h5>
            <p class="card-text"><b>Rp 3.020.000</b></p>
            <a href="#" class="btn btn-primary">BELI SEKARANG</a>
                 </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <img src="https://www.footlocker.id/media/catalog/product/cache/f57d6f7ebc711fc328170f0ddc174b08/0/1/01-ADIDAS-FFSSBADI5-ADIEG4958-Multicolor.jpg" class="card-img-top" alt="...">
                <div class="card-body">
                <h5 class="card-title">SuperStar</h5>
                <p class="card-text"><b>Rp 380.000</b></p>
                <a href="#" class="btn btn-primary">BELI SEKARANG</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <img src="https://images.puma.com/image/upload/f_auto,q_auto,b_rgb:fafafa,w_2000,h_2000/global/398846/01/sv01/fnd/IDN/fmt/png/Sepatu-Speedcat-OG-Unisex-Sneakers" class="card-img-top" alt="...">
                <div class="card-body">
                <h5 class="card-title">Puma</h5>
                <p class="card-text"><b>Rp 2.766.000</b></p>
                <a href="#" class="btn btn-primary">BELI SEKARANG</a>
                </div>
            </div>
        </div>
    </div>
</div>
<p style="text-align: center; font-size: 20px;"><b>Sandal</b></p>
<div class="container mt-4">
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card h-100">
            <img src="https://www.crocs.co.id/media/catalog/product/cache/531613a3c0cbb734559a6dd30f67c5b0/0/8/0888-CCR10001-001000M1C-1.jpg" class="card-img-top" alt="...">
            <div class="card-body">
            <h5 class="card-title">Crocs</h5>
            <p class="card-text"><b>Rp 132.000</b></p>
            <a href="#" class="btn btn-primary">BELI SEKARANG</a>
                 </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQqj6lfWjcn2T0OFa0kr-PbxKWE9HOQRNF2OA&s" class="card-img-top" alt="...">
                <div class="card-body">
                <h5 class="card-title">Poppy</h5>
                <p class="card-text"><b>Rp 32.000</b></p>
                <a href="#" class="btn btn-primary">BELI SEKARANG</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <img src="https://www.footstepfootwear.com/wp-content/uploads/2019/12/11.png" class="card-img-top" alt="...">
                <div class="card-body">
                <h5 class="card-title">Footstep</h5>
                <p class="card-text"><b>Rp 76.000</b></p>
                <a href="#" class="btn btn-primary">BELI SEKARANG</a>
                </div>
            </div>
        </div>
    </div>
</div>
<p style="text-align: center; font-size: 20px;"><b>Tas</b></p>
<div class="container mt-4">
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card h-100">
            <img src="https://torch.id/cdn/shop/files/KashiwaGreyNL2.jpg?v=1757301002" class="card-img-top" alt="...">
            <div class="card-body">
            <h5 class="card-title">Torch</h5>
            <p class="card-text"><b>Rp 432.000</b></p>
            <a href="#" class="btn btn-primary">BELI SEKARANG</a>
                 </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <img src="https://down-id.img.susercontent.com/file/id-11134207-7r98q-lxrpz61kx8bf23" class="card-img-top" alt="...">
                <div class="card-body">
                <h5 class="card-title">X-Pro</h5>
                <p class="card-text"><b>Rp 182.000</b></p>
                <a href="#" class="btn btn-primary">BELI SEKARANG</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <img src="https://id.louisvuitton.com/images/is/image/lv/1/PP_VP_L/louis-vuitton-mini-shopper-tote--M27019_PM2_Front%20view.jpg" class="card-img-top" alt="...">
                <div class="card-body">
                <h5 class="card-title">Louis Vuitton</h5>
                <p class="card-text"><b>Rp 206.000</b></p>
                <a href="#" class="btn btn-primary">BELI SEKARANG</a>
                </div>
            </div>
        </div>
    </div>
</div>
<p style="text-align: center; font-size: 20px;"><b>Aksesoris</b></p>
<div class="container mt-4">
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card h-100">
            <img src="https://vernyx.com/cdn/shop/products/GLG6421_600x.jpg?v=1527263294" class="card-img-top" alt="...">
            <div class="card-body">
            <h5 class="card-title">Gelang</h5>
            <p class="card-text"><b>Rp 3.000.000</b></p>
            <a href="#" class="btn btn-primary">BELI SEKARANG</a>
                 </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <img src="https://www.juenejewelry.com/cdn/shop/files/cincin-emas-7k-ciara-gold-ring-garden-collection-juene-jewelry-765083.jpg?v=1733968683" class="card-img-top" alt="...">
                <div class="card-body">
                <h5 class="card-title">Cinin</h5>
                <p class="card-text"><b>Rp 5.000.000</b></p>
                <a href="#" class="btn btn-primary">BELI SEKARANG</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <img src="https://www.juenejewelry.com/cdn/shop/files/kalung-serut-emas-7k-betty-gold-necklace-luxia-collection-juene-jewelry-506579.jpg?v=1733968940" class="card-img-top" alt="...">
                <div class="card-body">
                <h5 class="card-title">kalung</h5>
                <p class="card-text"><b>Rp 7.000.000</b></p>
                <a href="#" class="btn btn-primary">BELI SEKARANG</a>
                </div>
            </div>
        </div>
    </div>
</div>
<p style="text-align: center; font-size: 20px;"><b>Pakaian</b></p>
<div class="container mt-4">
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card h-100">
            <img src="https://id.louisvuitton.com/images/is/image/lv/1/PP_VP_L/louis-vuitton-knitted-cotton-t-shirt--HSN32WAUR600_PM2_Front%20view.jpg" class="card-img-top" alt="...">
            <div class="card-body">
            <h5 class="card-title">Luis Vito</h5>
            <p class="card-text"><b>Rp 19.000.000</b></p>
            <a href="#" class="btn btn-primary">BELI SEKARANG</a>
                 </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <img src="https://images.voila.id/pr:sharp/rs:fit:2048:0/plain/https%3A%2F%2Fassets.voila.id%2Fvoila%2Fimages%2Fproduct%2Fgucci%2F3product-814273-XKEJP-1070-Xms-2024-12-27T1550520700.jpeg@webp" class="card-img-top" alt="...">
                <div class="card-body">
                <h5 class="card-title">Zara</h5>
                <p class="card-text"><b>Rp 3.000.000</b></p>
                <a href="#" class="btn btn-primary">BELI SEKARANG</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <img src="https://assets.voila.id/voila/images/product/rucas/1product-RCSTOTHALL001-Xms-2025-11-12T1618450700.jpeg" class="card-img-top" alt="...">
                <div class="card-body">
                <h5 class="card-title">Rucas</h5>
                <p class="card-text"><b>Rp 800.000</b></p>
                <a href="#" class="btn btn-primary">BELI SEKARANG</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection