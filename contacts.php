<?php
ini_set('display_errors',1); ini_set('display_startup_errors',1); error_reporting(E_ALL);
include "../inc/dbinfo.inc";

$dsn = "mysql:host=".DB_SERVER.";dbname=".DB_DATABASE.";charset=utf8mb4";
try {
  $pdo = new PDO($dsn, DB_USERNAME, DB_PASSWORD, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
} catch (Throwable $e) { die("Falha ao conectar: ".$e->getMessage()); }

$pdo->exec("
CREATE TABLE IF NOT EXISTS contacts (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  name         VARCHAR(120)          NOT NULL,
  email        VARCHAR(180)          NOT NULL,
  phone        VARCHAR(20)           NULL,
  birth_date   DATE                  NULL,
  status       ENUM('novo','ativo','inativo') NOT NULL DEFAULT 'novo',
  credit_limit DECIMAL(10,2)         NOT NULL DEFAULT 0.00,
  notes        TEXT                  NULL,
  is_active    TINYINT(1)            NOT NULL DEFAULT 1,
  created_at   TIMESTAMP             NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at   TIMESTAMP             NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_contacts_email (email),
  KEY idx_contacts_status (status),
  KEY idx_contacts_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

$errors=[]; if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['__form']??'')==='create'){
  $name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $phone=trim($_POST['phone']??'');
  $birth=trim($_POST['birth_date']??''); $status=in_array($_POST['status']??'',['novo','ativo','inativo'])?$_POST['status']:'novo';
  $limit=trim($_POST['credit_limit']??'0'); $notes=trim($_POST['notes']??''); $active=isset($_POST['is_active'])?1:0;
  if($name==='')$errors[]='Nome é obrigatório.'; if($email===''||!filter_var($email,FILTER_VALIDATE_EMAIL))$errors[]='Email inválido.';
  if($limit!==''&&!is_numeric($limit))$errors[]='Limite de crédito deve ser numérico.';
  if(!$errors){
    try{
      $stmt=$pdo->prepare("INSERT INTO contacts (name,email,phone,birth_date,status,credit_limit,notes,is_active) VALUES (?,?,?,?,?,?,?,?)");
      $stmt->execute([$name,$email,$phone,$birth?:null,$status,(float)$limit,$notes,$active]);
      header("Location: ".$_SERVER['REQUEST_URI']."?ok=1"); exit;
    }catch(Throwable $e){ $errors[]=$e->getCode()==='23000'?'Já existe um contato com este e-mail.':'Erro: '.$e->getMessage(); }
  }
}
$q=trim($_GET['q']??''); $params=[]; $where=$q!==''?"WHERE (name LIKE :q OR email LIKE :q OR phone LIKE :q)":'';
if($where){$params[':q']='%'.$q.'%';}
$rows=$pdo->prepare("SELECT * FROM contacts $where ORDER BY created_at DESC"); $rows->execute($params); $rows=$rows->fetchAll();
?>
<!doctype html><html lang="pt-br"><head><meta charset="utf-8"><title>Contatos</title><meta name="viewport" content="width=device-width, initial-scale=1"><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-50 text-gray-900">
<div class="max-w-5xl mx-auto p-6">
  <header class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-bold">Contatos</h1>
    <form method="get" class="flex gap-2">
      <input name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Buscar por nome, email, telefone" class="px-3 py-2 rounded-lg border border-gray-300 bg-white w-72" />
      <button class="px-4 py-2 rounded-lg bg-gray-900 text-white">Buscar</button>
      <a href="contacts.php" class="px-4 py-2 rounded-lg bg-white border border-gray-300">Limpar</a>
    </form>
  </header>
  <?php if(isset($_GET['ok'])): ?><div class="mb-4 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800">✅ Contato criado com sucesso!</div><?php endif; ?>
  <?php if($errors): ?><div class="mb-4 p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-800"><div class="font-semibold mb-1">Erros:</div><ul class="list-disc list-inside"><?php foreach($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  <section class="grid md:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl shadow p-5 border border-gray-100">
      <h2 class="text-lg font-semibold mb-4">Novo contato</h2>
      <form method="post" class="space-y-3">
        <input type="hidden" name="__form" value="create" />
        <div><label class="block text-sm mb-1">Nome*</label><input name="name" required class="w-full px-3 py-2 rounded-lg border border-gray-300 bg-white" /></div>
        <div><label class="block text-sm mb-1">Email*</label><input type="email" name="email" required class="w-full px-3 py-2 rounded-lg border border-gray-300 bg-white" /></div>
        <div class="grid grid-cols-2 gap-3">
          <div><label class="block text-sm mb-1">Telefone</label><input name="phone" class="w-full px-3 py-2 rounded-lg border border-gray-300 bg-white" /></div>
          <div><label class="block text-sm mb-1">Nascimento</label><input type="date" name="birth_date" class="w-full px-3 py-2 rounded-lg border border-gray-300 bg-white" /></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div><label class="block text-sm mb-1">Status</label>
            <select name="status" class="w-full px-3 py-2 rounded-lg border border-gray-300 bg-white">
              <option value="novo">Novo</option><option value="ativo">Ativo</option><option value="inativo">Inativo</option>
            </select>
          </div>
          <div><label class="block text-sm mb-1">Limite de crédito</label><input name="credit_limit" type="number" step="0.01" min="0" value="0.00" class="w-full px-3 py-2 rounded-lg border border-gray-300 bg-white" /></div>
        </div>
        <div><label class="block text-sm mb-1">Notas</label><textarea name="notes" rows="3" class="w-full px-3 py-2 rounded-lg border border-gray-300 bg-white"></textarea></div>
        <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_active" checked class="rounded border-gray-300" /><span>Ativo</span></label>
        <div class="pt-2"><button class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">Salvar</button></div>
      </form>
    </div>
    <div class="bg-white rounded-2xl shadow p-5 border border-gray-100">
      <h2 class="text-lg font-semibold mb-4">Lista de contatos</h2>
      <div class="overflow-auto">
        <table class="min-w-full text-sm">
          <thead><tr class="text-left bg-gray-50"><th class="p-2">#</th><th class="p-2">Nome</th><th class="p-2">Email</th><th class="p-2">Telefone</th><th class="p-2">Nasc.</th><th class="p-2">Status</th><th class="p-2">Limite</th><th class="p-2">Ativo</th><th class="p-2">Criado</th></tr></thead>
          <tbody>
          <?php foreach($rows as $r): ?>
            <tr class="border-b last:border-b-0">
              <td class="p-2"><?= (int)$r['id'] ?></td>
              <td class="p-2"><?= htmlspecialchars($r['name']) ?></td>
              <td class="p-2"><?= htmlspecialchars($r['email']) ?></td>
              <td class="p-2"><?= htmlspecialchars($r['phone'] ?? '-') ?></td>
              <td class="p-2"><?= htmlspecialchars($r['birth_date'] ?? '-') ?></td>
              <td class="p-2"><span class="px-2 py-0.5 rounded-full <?php if($r['status']==='ativo')echo'bg-emerald-100 text-emerald-800'; elseif($r['status']==='novo')echo'bg-sky-100 text-sky-800'; else echo'bg-gray-200 text-gray-800'; ?>"><?= htmlspecialchars($r['status']) ?></span></td>
              <td class="p-2">R$ <?= number_format((float)$r['credit_limit'], 2, ',', '.') ?></td>
              <td class="p-2"><?= ((int)$r['is_active']===1)?'✅':'—' ?></td>
              <td class="p-2"><?= htmlspecialchars($r['created_at']) ?></td>
            </tr>
          <?php endforeach; if(empty($rows)): ?><tr><td colspan="9" class="p-4 text-center text-gray-500">Sem registros</td></tr><?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>
</body></html>
