/* Ezt ket helyen hasznalja a program:
 * - alkotas_feltoltese.php
 * - alkotas_szerkesztese.php */

// Alkotas ellenorzese
function Validate()

{
  if (document.formalkotas.cikk_cim.value.length<1)

   {
     alert("Kérlek, töltsd ki az alkotás címét!");
     return false;
   }

  if (document.formalkotas.cikk_szoveg.value.length<1)

   {
     alert("Kérlek, töltsd ki az alkotás szövegét!");
     return false;
   }

  if (document.formalkotas.cikk_szoveg.value.length>64000)

   {
     alert("Az alkotás szövege túl hosszú! Légy szíves több részletben beküldeni.");
     return false;
   }

  return true;
}

