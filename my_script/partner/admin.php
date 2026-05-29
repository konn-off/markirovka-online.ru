<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Реквизиты организации</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-container">
    <div class="form-header">
        <span>Реквизиты организации</span>
        <i class="close-icon">✖</i>
    </div>
    <div class="form-body">
        <!-- Реквизиты организации -->
        <label for="org-type">ТИП ОРГАНИЗАЦИИ</label>
        <select id="org-type" class="input-field">
            <option value="yr">Юридическое лицо</option>
            <option value="ip">Индивидуальный предприниматель</option>
        </select>
        
        <!--label for="req-name">НАИМЕНОВАНИЕ РЕКВИЗИТОВ</label>
        <input type="text" id="req-name" placeholder="Введите название реквизитов" class="input-field">
        
        <label for="search-inn">ИНН или НАЗВАНИЕ ЮР. ЛИЦА</label>
        <div class="search-box">
            <svg viewBox="0 0 24 24"><path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
            <input type="text" id="search-inn" placeholder="Введите ИНН или название юр.лица" class="input-field search-input">
        </div-->
        
        <label for="org-name">НАИМЕНОВАНИЕ ОРГАНИЗАЦИИ</label>
        <input type="text" id="org-name" required class="input-field">
        
        <label for="inn">ИНН</label>
        <input type="text" id="inn" required class="input-field">
        
        <label for="kpp">КПП</label>
        <input type="text" id="kpp" required class="input-field">
        
        <label for="ogrn">ОГРН</label>
        <input type="text" id="ogrn" required class="input-field">
        
        <label for="legal-address">ЮРИДИЧЕСКИЙ АДРЕС</label>
        <textarea id="legal-address" class="input-field address-textarea"></textarea>
        
        <!-- Система налогообложения -->
        <label for="tax-system">СИСТЕМА НАЛОГООБЛОЖЕНИЯ</label>
        <div class="radio-group">
          <div>
            <input type="radio" id="usn-no-nds" name="tax-system" checked>
            <label for="usn-no-nds">УСН БЕЗ НДС</label>
          </div>
          <div>
            <input type="radio" id="usn-ndsc-5pct" name="tax-system">
            <label for="usn-ndsc-5pct">УСН С НДС 5%</label>
          </div>
          <div>
            <input type="radio" id="usn-ndsc-7pct" name="tax-system">
            <label for="usn-ndsc-7pct">УСН С НДС 7%</label>
          </div>
          <div>
            <input type="radio" id="osn-nds-22pct" name="tax-system">
            <label for="osn-nds-22pct">ОСН НДС 22%</label>
          </div>
        </div>

        <!-- ЭДО и электронная почта -->
        <label for="edo-id">ВАШ ID В ЭДО</label>
        <input type="text" id="edo-id" placeholder="Введите ID из вашего ЭДО" required class="input-field">
        
        <label for="email-edo">ЭЛЕКТРОННАЯ ПОЧТА УКАЗАННАЯ В ЭДО</label>
        <input type="email" id="email-edo" placeholder="Введите почту из вашего ЭДО" required class="input-field">
        
        <label>УКАЖИТЕ ТИП ЭДО</label>
        <div class="radio-group">
          <div>
            <input type="radio" id="diadoc" name="edo-type" checked>
            <label for="diadoc">Диадок</label>
          </div>
          <div>  
            <input type="radio" id="sbis" name="edo-type">
            <label for="sbis">СБИС</label>
          </div>
          <div>  
            <input type="radio" id="astra" name="edo-type">
            <label for="astra">Контур.Астрал</label>
          </div>
          <div>  
            <input type="radio" id="takcom" name="edo-type">
            <label for="takcom">Такском</label>
          </div>
        </div>

        <!-- Информация о заявке -->
        <div class="info-block">
            В течение 7 рабочих дней, мы отправим вам заявку на указанный ID.
        </div>

        <!-- Банковские реквизиты -->
        <label for="bank-name">НАИМЕНОВАНИЕ БАНКА</label>
        <input type="text" id="bank-name" placeholder="Введите название банка" required class="input-field">
        
        <label for="corr-account">КОРРЕСПОНДЕНТСКИЙ СЧЕТ</label>
        <input type="text" id="corr-account" placeholder="Введите номер корреспондентского счета" required class="input-field">
        
        <label for="bic">БИК БАНКА</label>
        <input type="text" id="bic" placeholder="Введите БИК" required class="input-field">
        
        <label for="calc-account">РАСЧЕТНЫЙ СЧЕТ</label>
        <input type="text" id="calc-account" placeholder="Введите номер расчетного счета" required class="input-field">

        <!-- Согласие с офертой -->
        <div class="checkbox-block">
            <input type="checkbox" id="offer-accept">
            <label for="offer-accept">Принять условия оферты</label>
        </div>
        
        <!-- Кнопка добавить реквизиты -->
        <input type="button" value="Добавить реквизиты" class="button_rekvizit">
    </div>
</div>
<script src="validation.js"></script>
</body>
</html>