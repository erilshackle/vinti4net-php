# Changelog da API pública

Compara a API pública de `src/` entre releases. É gerado pelo histórico Git e mostra classes, métodos, propriedades e constantes adicionados ou removidos.

Versões sem alterações públicas são omitidas. Os métodos são comparados por nome e assinatura.
## 2.4.0 → 2.5.0

[Ver diff no GitHub](https://github.com/erilshackle/vinti4net-php/compare/v2.4.0...v2.5.0)

```diff
+ class Erilshk\Sisp\Core\Token
+ class Erilshk\Sisp\Utils\CountryCode
+ method Erilshk\Sisp\Vinti4Net::prepareTokenCancellation(string $token)
+ method Erilshk\Sisp\Vinti4Net::prepareTokenPurchase(string $token, float|string $amount)
+ method Erilshk\Sisp\Vinti4Net::prepareTokenRecharge(string $token, float|string $amount, int $entity, string $number)
+ method Erilshk\Sisp\Vinti4Net::prepareTokenRequest(float|string $minimumAmount)
+ method Erilshk\Sisp\Vinti4Net::prepareTokenServicePayment(string $token, float|string $amount, int $entity, string $number)
+ method Erilshk\Sisp\Vinti4Net::processTokenResponse(array $postData, ?string $expectedCode = null)
+ method Erilshk\Sisp\Vinti4Response::getToken()
+ method Erilshk\Sisp\Vinti4Response::getTokenDescription()
+ method Erilshk\Sisp\Vinti4Response::getTokenLimits()
```


## 2.3.2 → 2.4.0

[Ver diff no GitHub](https://github.com/erilshackle/vinti4net-php/compare/v2.3.2...v2.4.0)

```diff
+ class Erilshk\Sisp\Currency
+ class Erilshk\Sisp\Entity
- method Erilshk\Sisp\Billing::without3DS()
+ method Erilshk\Sisp\Billing::account(string $id, ?string $createdAt = null, ?string $changedAt = null, ?string $passwordChangedAt = null, ?string $ageIndicator = null, ?string $passwordChangeIndicator = null, bool $suspicious = false)
~ method Erilshk\Sisp\Billing::addrMatch(bool $value) → addrMatch(bool|string $value)
~ method Erilshk\Sisp\Billing::addressMatchesShipping(bool $matches = true) → addressMatchesShipping(bool|string $matches = true)
~ method Erilshk\Sisp\Vinti4Net::preparePurchase(float|string $amount, array|Billing $billing, string $currency = 'CVE') → preparePurchase(float|string $amount, array|Billing $billing, string $currency = Currency::CVE)
```


## 2.2.1 → 2.3.1

[Ver diff no GitHub](https://github.com/erilshackle/vinti4net-php/compare/v2.2.1...v2.3.1)

```diff
+ const Erilshk\Sisp\Core\Sisp::DEFAULT_3DS_SERVER_URL
+ property Erilshk\Sisp\Vinti4Response::$operation
+ method Erilshk\Sisp\Billing::without3DS()
+ method Erilshk\Sisp\Core\Sisp::generateReference(bool $random = false)
+ method Erilshk\Sisp\Core\Sisp::generateSession()
+ method Erilshk\Sisp\Receipt\Receipt::renderRefund(int|string $amount, ?string $originalTransactionId = null, array $data = [])
+ method Erilshk\Sisp\Vinti4Net::generateMerchantRef(bool $random = false)
+ method Erilshk\Sisp\Vinti4Response::getMaskedPan()
+ method Erilshk\Sisp\Vinti4Response::isDccEnabled()
+ method Erilshk\Sisp\Vinti4Response::renderRefundReceipt(int|string $amount, ?string $originalTransactionId = null, array $data = [])
~ method Erilshk\Sisp\Vinti4Response::__construct(string $status, string $message, bool $success, array $data = [], array $dcc = [], array $debug = [], ?string $detail = null) → __construct(string $status, string $message, bool $success, array $data = [], array $dcc = [], array $debug = [], ?string $detail = null, ?string $operation = null)
~ method Erilshk\Sisp\Vinti4Response::fromProcessorResult(array $result) → fromProcessorResult(array $result, ?string $operation = null)
```


## 2.1.0 → 2.2.0

[Ver diff no GitHub](https://github.com/erilshackle/vinti4net-php/compare/v2.1.0...v2.2.0)

```diff
- class Erilshk\Sisp\Traits\ReceiptRenderer
+ class Erilshk\Sisp\Exceptions\Vinti4Exception
+ class Erilshk\Sisp\Receipt\Receipt
+ const Erilshk\Sisp\Vinti4Response::CANCELLED
+ const Erilshk\Sisp\Vinti4Response::ERROR
+ const Erilshk\Sisp\Vinti4Response::INVALID_FINGERPRINT
+ const Erilshk\Sisp\Vinti4Response::SUCCESS
- method Erilshk\Sisp\Vinti4Response::GetAdditionalErrorMessage()
+ method Erilshk\Sisp\Billing::accountId(string $value)
+ method Erilshk\Sisp\Billing::accountInfo(array $info)
+ method Erilshk\Sisp\Billing::addressMatchesShipping(bool $matches = true)
+ method Erilshk\Sisp\Billing::from(array $data)
+ method Erilshk\Sisp\Vinti4Response::generateReceiptHtml(?string $companyName = null, bool $styled = true)
+ method Erilshk\Sisp\Vinti4Response::generateReceiptText(?string $companyName = null)
+ method Erilshk\Sisp\Vinti4Response::getAdditionalErrorMessage()
+ method Erilshk\Sisp\Vinti4Response::hasFailed()
+ method Erilshk\Sisp\Vinti4Response::renderDccReceipt(array $data = [])
+ method Erilshk\Sisp\Vinti4Response::renderReceipt(?string $template = null, array $data = [])
~ method Erilshk\Sisp\Vinti4Net::setMerchant(string $reference, ?string $session = null) (sem retorno declarado → :self)
~ method Erilshk\Sisp\Billing::acctID(string $v) → acctID(string $value)
~ method Erilshk\Sisp\Billing::addrMatch(bool $v) → addrMatch(bool $value)
~ method Erilshk\Sisp\Billing::address(string $v) → address(string $value)
~ method Erilshk\Sisp\Billing::address2(string $v) → address2(string $value)
~ method Erilshk\Sisp\Billing::address3(string $v) → address3(string $value)
~ method Erilshk\Sisp\Billing::city(string $v) → city(string $value)
~ method Erilshk\Sisp\Billing::country(string $v) → country(string $value)
~ method Erilshk\Sisp\Billing::email(string $v) → email(string $value)
~ method Erilshk\Sisp\Billing::postalCode(string $v) → postalCode(string $value)
~ method Erilshk\Sisp\Billing::shipAddress(string $v) → shipAddress(string $value)
~ method Erilshk\Sisp\Billing::shipCity(string $v) → shipCity(string $value)
~ method Erilshk\Sisp\Billing::shipCountry(string $v) → shipCountry(string $value)
~ method Erilshk\Sisp\Billing::shipPostalCode(string $v) → shipPostalCode(string $value)
~ method Erilshk\Sisp\Billing::shipState(string $v) → shipState(string $value)
~ method Erilshk\Sisp\Billing::state(string $v) → state(string $value)
~ method Erilshk\Sisp\Billing::suspicious(bool $v = true) → suspicious(bool $suspicious = true)
```


## 2.0.0 → 2.1.0

[Ver diff no GitHub](https://github.com/erilshackle/vinti4net-php/compare/v2.0.0...v2.1.0)

```diff
+ method Erilshk\Sisp\Traits\ReceiptRenderer::generateReceiptText(?string $companyName = null)
~ method Erilshk\Sisp\Traits\ReceiptRenderer::generateReceiptHtml(?string $companyName = null, bool $text = false) → generateReceiptHtml(?string $companyName = null, bool $styled = true)
```


## 1.1.1 → 2.0.0

[Ver diff no GitHub](https://github.com/erilshackle/vinti4net-php/compare/v1.1.1...v2.0.0)

```diff
- class Erilshk\Vinti4Net\Billing
- class Erilshk\Vinti4Net\Core\Payment
- class Erilshk\Vinti4Net\Core\Refund
- class Erilshk\Vinti4Net\Core\Sisp
- class Erilshk\Vinti4Net\Traits\ReceiptRenderer
- class Erilshk\Vinti4Net\Vinti4Net
- class Erilshk\Vinti4Net\Vinti4Response
+ class Erilshk\Sisp\Billing
+ class Erilshk\Sisp\Core\Payment
+ class Erilshk\Sisp\Core\Refund
+ class Erilshk\Sisp\Core\Sisp
+ class Erilshk\Sisp\Traits\ReceiptRenderer
+ class Erilshk\Sisp\Vinti4Net
+ class Erilshk\Sisp\Vinti4Response
```
