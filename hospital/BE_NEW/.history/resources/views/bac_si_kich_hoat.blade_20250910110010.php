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
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <h1>Hello, world!</h1>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>