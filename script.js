// Calcular idade automaticamente
document.getElementById('data_nascimento').addEventListener('change', function() {
  const data = new Date(this.value);
  const hoje = new Date();
  let idade = hoje.getFullYear() - data.getFullYear();
  const m = hoje.getMonth() - data.getMonth();
  if (m < 0 || (m === 0 && hoje.getDate() < data.getDate())) {
    idade--;
  }
  document.getElementById('idade').value = idade;
});

// Adicionar campos de experiência
$(document).ready(function() {
  $('#add-experiencia').click(function() {
    $('#experiencias').append(`
      <div class="experiencia space-y-2 mb-4 border-t pt-4">
        <input type="text" name="empresa[]" class="w-full p-2 border rounded-lg" placeholder="Empresa">
        <input type="text" name="cargo[]" class="w-full p-2 border rounded-lg" placeholder="Cargo">
        <textarea name="descricao[]" class="w-full p-2 border rounded-lg" placeholder="Descrição"></textarea>
      </div>
    `);
  });
});
