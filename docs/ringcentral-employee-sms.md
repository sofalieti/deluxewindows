# Внутренние SMS для сотрудников: согласие и регистрация

Форма: [Employee SMS alerts](https://www.deluxewindows.com/employee-sms). Она открывается с телефона без входа. Подтверждение приходит только на email учётной записи сотрудника с доступом к разделу Leads. Клиентские формы для этой программы не используются.

## Как сотрудник даёт согласие

1. Открыть **Employee SMS alerts** по прямой ссылке.
2. Указать email своей рабочей учётной записи, мобильный номер и полное имя (электронная подпись).
3. Прочитать текст согласия и ссылки на [Privacy Policy](https://www.deluxewindows.com/privacy-policy#employee-sms-privacy) и [Employee SMS Terms](https://www.deluxewindows.com/terms#employee-sms-terms). Галочка не отмечена заранее. Можно уйти со страницы и продолжать пользоваться админкой без согласия.
4. Отметить галочку и нажать **Send confirmation email**. Открыть ссылку из письма и нажать **Confirm SMS consent**. Сохраняются сотрудник, номер, подписанное имя, время, текст и версия согласия. Номер и подпись зашифрованы в базе.
5. Для отзыва использовать **Withdraw SMS consent** внизу той же формы и подтвердить по почте. При смене номера сотрудник подтверждает новое согласие, а прежнее закрывается. Для уже вошедших сотрудников осталась [форма в админке](https://www.deluxewindows.com/admin/employee-sms).

## Что указать RingCentral при повторной подаче

Попросить поддержку подтвердить категорию для **автоматических внутренних уведомлений** о новых заявках, изменениях встреч и задачах. Не описывать это как ручную переписку сотрудников. Указать фактический тип сообщений, ожидаемую частоту и примеры; не включать клиентские сообщения в эту заявку.

В поле **How do you obtain consent to send text messages?** можно использовать этот текст:

> Employees open https://www.deluxewindows.com/employee-sms on their mobile device. The form is publicly viewable without sign-in. Employees enter their existing employee account email address, their own mobile number, and their full name as an electronic signature. The employee optionally checks the SMS consent box (unchecked by default), selects Send confirmation email, then opens the link sent to their employee account email and selects Confirm SMS consent. Requests for non-employee accounts cannot be confirmed. The on-screen disclosure describes automated internal alerts from Deluxe Windows, Inc. about new leads, appointment changes, and tasks that need attention. Message frequency may vary. Message and data rates may apply. Reply STOP to opt out or HELP for assistance. Consent is voluntary and not required for employment. Privacy Policy: https://www.deluxewindows.com/privacy-policy#employee-sms-privacy. Employee SMS Terms: https://www.deluxewindows.com/terms#employee-sms-terms. Employees can withdraw consent on the same page and confirm the request by email. This program does not send SMS to customers.

Ревьюеру дать прямой публичный URL формы. Если RingCentral запросит подтверждение закрытого шага, приложить скриншот письма и экрана подтверждения с тестовыми данными, скрыв адрес и одноразовую ссылку. См. [разбор ошибки 806](https://support.ringcentral.com/article-v2/Troubleshooting-TCR-rejection-codes.html?brand=RingCentral&language=en_US&product=RingEX) и [требования к согласию](https://support.ringcentral.com/article-v2/SMS-consent-requirements-and-examples.html?brand=RingCentral&language=en_US&product=RingEX).

## Перед включением рассылки

Форма только сохраняет согласие. После одобрения кампании и назначения номера нужно отдельно подключить отправку и проверить цепочку целиком: SMS только на номера с действующим согласием сотрудников, сообщение о подписке, ответы HELP и STOP и блокировка отправки после отписки как по SMS, так и через админку. В заявке и примерах должны быть те же правила и сообщения, которые реально будут настроены в RingCentral.
