<div class="card shadow rounded-3">
  <div class="card-header bg-dark text-warning fw-bold">
    Kích hoạt tài khoản bác sĩ
  </div>
  <div class="card-body">
    <p>Chào bạn, {{ $data['ho_ten'] }}</p>
    <p>Bạn được tạo mã kích hoạt bác sĩ thành công</p>
    <p>
      Đây là link kích hoạt: 
      <a href="{{ $data['link'] }}">{{ $data['link'] }}</a>
    </p>
    <a href="{{ $data['link'] }}" class="btn btn-primary">
      Kích hoạt ngay
    </a>
  </div>
</div>



sty