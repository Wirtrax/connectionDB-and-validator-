{
  /* <input 
    type="tel" 
    id="phone" 
    placeholder="+7 (XXX)-XXX-XX-XX" 
    oninput="formatPhoneInput(this)" - событие со значением вызываемой функции + передаваемый параметр именно это поле ввода
    maxlength="18"
>
<script> */
}
function formatPhoneInput(input) {
  let value = input.value.replace(/\D/g, "");

  if (value.startsWith("8")) {
    value = "7" + value.substring(1);
  } else if (!value.startsWith("7")) {
    value = "7" + value;
  }

  let formattedValue = "+7";
  if (value.length > 1) formattedValue += " (" + value.substring(1, 4);
  if (value.length > 4) formattedValue += ")-" + value.substring(4, 7);
  if (value.length > 7) formattedValue += "-" + value.substring(7, 9);
  if (value.length > 9) formattedValue += "-" + value.substring(9, 11);

  input.value = formattedValue;
}
// </script>
