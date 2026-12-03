<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }
require __DIR__ . '/config.php';

function out($data, int $status=200): void {
  http_response_code($status);
  echo json_encode($data, JSON_UNESCAPED_UNICODE);
  exit;
}
function body(): array {
  $raw = file_get_contents('php://input');
  $data = json_decode($raw ?: '{}', true);
  return is_array($data) ? $data : [];
}
function cleanText($v, int $max=160): string {
  return mb_substr(trim((string)$v), 0, $max);
}

function uploadProductImage(array $file): string {
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload gambar gagal.');
    }

    if ($file['size'] > 3 * 1024 * 1024) {
        throw new RuntimeException('Ukuran gambar maksimal 3 MB.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($allowed[$mime])) {
        throw new RuntimeException(
            'Format gambar harus JPG, PNG, atau WEBP.'
        );
    }

    $directory = __DIR__ . '/assets/products/';

    if (!is_dir($directory)) {
        if (!mkdir($directory, 0755, true)) {
            throw new RuntimeException(
                'Folder penyimpanan gambar gagal dibuat.'
            );
        }
    }

    $filename = bin2hex(random_bytes(16))
        . '.' . $allowed[$mime];

    $destination = $directory . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException(
            'Gambar tidak dapat disimpan.'
        );
    }

    return 'assets/products/' . $filename;
}


$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

try {

  if ($action === 'upload-product-image' && $method === 'POST') {
    $productId = (int)($_POST['product_id'] ?? 0);

    if ($productId < 1) {
      out(['error' => 'ID produk tidak valid.'], 422);
    }

    if (!isset($_FILES['image'])) {
      out(['error' => 'Pilih gambar produk terlebih dahulu.'], 422);
    }

    $check = $pdo->prepare(
      "SELECT id FROM products WHERE id = ?"
    );

    $check->execute([$productId]);

    if (!$check->fetch()) {
      out(['error' => 'Produk tidak ditemukan.'], 404);
    }

    try {
      $imagePath = uploadProductImage($_FILES['image']);

      $update = $pdo->prepare(
        "UPDATE products SET image = ? WHERE id = ?"
      );

      $update->execute([$imagePath, $productId]);

      out([
        'message' => 'Foto produk berhasil disimpan.',
        'image' => $imagePath
      ]);

    } catch (RuntimeException $e) {
      out(['error' => $e->getMessage()], 422);
    }
  }

  if ($action === 'dashboard' && $method === 'GET') {
    $today = $pdo->query("SELECT COALESCE(SUM(total),0) sales, COUNT(*) transactions FROM transactions WHERE DATE(created_at)=CURDATE()")->fetch();
    $counts = $pdo->query("SELECT COUNT(*) total_products, SUM(stock <= min_stock AND stock > 0) low_stock, SUM(stock <= 0) out_stock, COALESCE(SUM(stock*cost_price),0) inventory_value FROM products")->fetch();
    $recent = $pdo->query("SELECT invoice_no,total,payment_method,created_at FROM transactions ORDER BY id DESC LIMIT 6")->fetchAll();
    $alerts = $pdo->query("SELECT name,stock,unit,min_stock FROM products WHERE stock <= min_stock ORDER BY stock ASC LIMIT 6")->fetchAll();
    $best = $pdo->query("SELECT product_name,SUM(quantity) qty, SUM(line_total) revenue FROM transaction_items GROUP BY product_id,product_name ORDER BY qty DESC LIMIT 5")->fetchAll();
    $payments = $pdo->query("SELECT payment_method, COUNT(*) transactions, COALESCE(SUM(total),0) amount FROM transactions WHERE DATE(created_at)=CURDATE() GROUP BY payment_method ORDER BY amount DESC")->fetchAll();
    out(['today'=>$today,'counts'=>$counts,'recent'=>$recent,'alerts'=>$alerts,'best'=>$best,'payments'=>$payments]);
  }

  if ($action === 'categories' && $method === 'GET') {
    out($pdo->query("SELECT id,name FROM categories ORDER BY name")->fetchAll());
  }

  if ($action === 'products' && $method === 'GET') {
    $q = cleanText($_GET['q'] ?? '', 100);
    $sql = "SELECT p.*,c.name category FROM products p LEFT JOIN categories c ON c.id=p.category_id";
    $params = [];
    if ($q !== '') { $sql .= " WHERE p.name LIKE ? OR p.sku LIKE ? OR p.barcode LIKE ?"; $params = ["%$q%","%$q%","%$q%"]; }
    $sql .= " ORDER BY p.name";
    $st = $pdo->prepare($sql); $st->execute($params);
    out($st->fetchAll());
  }

  if ($action === 'products' && $method === 'POST') {
    $d = body();
    $name = cleanText($d['name'] ?? '');
    $sku = cleanText($d['sku'] ?? '',40);
    $price = (float)($d['selling_price'] ?? -1);
    $cost = (float)($d['cost_price'] ?? -1);
    $stock = (float)($d['stock'] ?? -1);
    if ($name==='' || $sku==='' || $price<0 || $cost<0 || $stock<0) out(['error'=>'Nama, SKU, harga, dan stok harus diisi dengan nilai yang valid.'],422);
    $st=$pdo->prepare("INSERT INTO products (sku,barcode,name,category_id,cost_price,selling_price,stock,unit,min_stock,expiry_date,supplier) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
    $st->execute([$sku,cleanText($d['barcode']??'',80),$name,(int)($d['category_id']??0) ?: null,$cost,$price,$stock,cleanText($d['unit']??'pcs',30),(float)($d['min_stock']??0),($d['expiry_date']??'') ?: null,cleanText($d['supplier']??'',120)]);
    out(['message'=>'Produk berhasil ditambahkan.','id'=>$pdo->lastInsertId()],201);
  }

  if ($action === 'products' && $method === 'PUT') {
    $d=body(); $id=(int)($d['id']??0);
    if ($id<1 || cleanText($d['name']??'')==='' || cleanText($d['sku']??'')==='') out(['error'=>'Data produk belum lengkap.'],422);
    $st=$pdo->prepare("UPDATE products SET sku=?,barcode=?,name=?,category_id=?,cost_price=?,selling_price=?,stock=?,unit=?,min_stock=?,expiry_date=?,supplier=? WHERE id=?");
    $st->execute([cleanText($d['sku'],40),cleanText($d['barcode']??'',80),cleanText($d['name']),(int)($d['category_id']??0) ?: null,(float)$d['cost_price'],(float)$d['selling_price'],(float)$d['stock'],cleanText($d['unit']??'pcs',30),(float)($d['min_stock']??0),($d['expiry_date']??'') ?: null,cleanText($d['supplier']??'',120),$id]);
    out(['message'=>'Produk berhasil diperbarui.']);
  }

  if ($action === 'products' && $method === 'DELETE') {
    $id=(int)($_GET['id']??0);
    $st=$pdo->prepare("DELETE FROM products WHERE id=?"); $st->execute([$id]);
    out(['message'=>'Produk berhasil dihapus.']);
  }

  if ($action === 'stock' && $method === 'POST') {
    $d=body(); $id=(int)($d['product_id']??0); $qty=(float)($d['quantity']??0);
    $type=$d['type']??'Masuk'; $note=cleanText($d['note']??'',255);
    if ($id<1 || $qty<=0 || !in_array($type,['Masuk','Keluar','Penyesuaian'],true)) out(['error'=>'Data pergerakan stok tidak valid.'],422);
    $pdo->beginTransaction();
    $st=$pdo->prepare("SELECT stock FROM products WHERE id=? FOR UPDATE"); $st->execute([$id]); $p=$st->fetch();
    if (!$p) { $pdo->rollBack(); out(['error'=>'Produk tidak ditemukan.'],404); }
    $new = $type==='Masuk' ? (float)$p['stock']+$qty : ($type==='Keluar' ? (float)$p['stock']-$qty : $qty);
    if ($new<0) { $pdo->rollBack(); out(['error'=>'Stok tidak mencukupi untuk pengeluaran tersebut.'],422); }
    $pdo->prepare("UPDATE products SET stock=? WHERE id=?")->execute([$new,$id]);
    $pdo->prepare("INSERT INTO stock_movements(product_id,movement_type,quantity,note) VALUES(?,?,?,?)")->execute([$id,$type,$qty,$note]);
    $pdo->commit();
    out(['message'=>'Stok berhasil diperbarui.','stock'=>$new]);
  }

  if ($action === 'movements' && $method === 'GET') {
    out($pdo->query("SELECT m.*,p.name,p.sku,p.unit FROM stock_movements m JOIN products p ON p.id=m.product_id ORDER BY m.id DESC LIMIT 100")->fetchAll());
  }

  if ($action === 'transactions' && $method === 'GET') {
    out($pdo->query("SELECT * FROM transactions ORDER BY id DESC LIMIT 100")->fetchAll());
  }

  if ($action === 'checkout' && $method === 'POST') {
    $d=body(); $items=$d['items']??[]; $methodPay=$d['payment_method']??'Tunai';
    if (!is_array($items) || count($items)===0) out(['error'=>'Keranjang masih kosong.'],422);
    if (!in_array($methodPay,['Tunai','QRIS','Transfer Bank','Kartu Debit'],true)) out(['error'=>'Metode pembayaran tidak valid.'],422);
    // Gabungkan item dengan produk sama agar pengecekan stok tidak bisa dilewati
    $merged=[];
    foreach ($items as $item) {
      if (!is_array($item)) out(['error'=>'Item transaksi tidak valid.'],422);
      $id=(int)($item['product_id']??0); $qty=(float)($item['quantity']??0);
      if ($id<1 || $qty<=0) out(['error'=>'Item transaksi tidak valid.'],422);
      $merged[$id]=($merged[$id]??0)+$qty;
    }
    $pdo->beginTransaction();
    $subtotal=0; $validated=[];
    foreach ($merged as $id=>$qty) {
      $st=$pdo->prepare("SELECT id,sku,name,selling_price,stock FROM products WHERE id=? FOR UPDATE"); $st->execute([$id]); $p=$st->fetch();
      if (!$p || (float)$p['stock']<$qty) { $pdo->rollBack(); out(['error'=>'Stok tidak cukup untuk '.($p['name']??'produk').'.'],422); }
      $line=$qty*(float)$p['selling_price']; $subtotal += $line; $validated[]=['p'=>$p,'qty'=>$qty,'line'=>$line];
    }
    $discount=(float)($d['discount']??0);
    if ($discount<0 || $discount>$subtotal) { $pdo->rollBack(); out(['error'=>'Diskon tidak valid. Nilainya tidak boleh negatif atau melebihi subtotal.'],422); }
    $total=$subtotal-$discount;
    if ($methodPay==='Tunai') {
      $paid=(float)($d['paid']??0);
      if ($paid<$total) { $pdo->rollBack(); out(['error'=>'Uang diterima kurang dari total pembayaran.'],422); }
    } else {
      // Non-tunai: nominal selalu sama dengan total, kembalian 0
      $paid=$total;
    }
    $change=$paid-$total;
    $invoice='STR-'.date('ymd').'-'.strtoupper(bin2hex(random_bytes(3)));
    $st=$pdo->prepare("INSERT INTO transactions(invoice_no,subtotal,discount,total,payment_method,paid,change_amount) VALUES(?,?,?,?,?,?,?)");
    $st->execute([$invoice,$subtotal,$discount,$total,$methodPay,$paid,$change]);
    $tid=(int)$pdo->lastInsertId();
    foreach($validated as $v) {
      $p=$v['p']; $qty=$v['qty'];
      $pdo->prepare("INSERT INTO transaction_items(transaction_id,product_id,product_name,sku,quantity,unit_price,line_total) VALUES(?,?,?,?,?,?,?)")->execute([$tid,$p['id'],$p['name'],$p['sku'],$qty,$p['selling_price'],$v['line']]);
      $pdo->prepare("UPDATE products SET stock=stock-? WHERE id=?")->execute([$qty,$p['id']]);
      $pdo->prepare("INSERT INTO stock_movements(product_id,movement_type,quantity,note) VALUES(?,'Penjualan',?,?)")->execute([$p['id'],$qty,'Transaksi '.$invoice]);
    }
    $pdo->commit();
    out(['message'=>'Transaksi berhasil disimpan.','invoice_no'=>$invoice,'subtotal'=>$subtotal,'discount'=>$discount,'total'=>$total,'paid'=>$paid,'payment_method'=>$methodPay,'change'=>$change]);
  }

  if ($action === 'report' && $method === 'GET') {
    $sales=$pdo->query("SELECT DATE(created_at) day, SUM(total) total, COUNT(*) count FROM transactions WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) GROUP BY DATE(created_at) ORDER BY day")->fetchAll();
    out(['sales'=>$sales]);
  }

  out(['error'=>'Endpoint tidak ditemukan.'],404);
} catch (PDOException $e) {
  if ($pdo->inTransaction()) $pdo->rollBack();
  $msg = $e->getCode()==='23000' ? 'SKU sudah digunakan atau data masih memiliki relasi transaksi.' : 'Terjadi kesalahan database.';
  out(['error'=>$msg],500);
} catch (Throwable $e) {
  if ($pdo->inTransaction()) $pdo->rollBack();
  out(['error'=>'Terjadi kesalahan pada server.'],500);
}