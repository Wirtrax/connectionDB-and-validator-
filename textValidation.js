function validateCyrillicInput(input) {
  // Разрешаем только кириллицу, пробелы и дефисы
  input.value = input.value.replace(/[^а-яёА-ЯЁ\s-]/g, "");

  // Первую букву делаем заглавной (опционально)
  if (input.value.length > 0) {
    input.value = input.value
      .split(/\s+/)
      .map((word) => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
      .join(" ");
  }
}
// <input
//   type="text"
//   id="fio"
//   placeholder="Иванов Иван Иванович"
//   oninput="validateCyrillicInput(this)"
//   pattern="[А-ЯЁа-яё\s-]+"
//   title="Только кириллические буквы, пробелы и дефисы"
// ></input>
