# Trendyol Unofficial SDK

Unofficial **Trendyol API** client for Python, JavaScript/TypeScript, Go, PHP, Ruby, Java and C#. Trendyol product data as JSON: search and browse products by keyword or category, product details with price and seller, customer reviews with ratings, answered questions, and the filters of any listing.

- **6 endpoints**, each returning JSON, with one method per endpoint in every language.
- **Works with no setup.** With no key, a client uses a shared demo key (30 requests a minute and 300 a day per network).
- **Your own key lifts the limit.** [Create a free key](https://maviapi.com/sign-up?utm_source=github&utm_medium=readme&utm_campaign=sdk-trendyol): a 7-day trial with 5,000 credits, no card.
- **Kept working.** The API is hosted by [maviapi](https://maviapi.com/apis/trendyol?utm_source=github&utm_medium=readme&utm_campaign=sdk-trendyol), which monitors it and repairs it when the website changes.

> This project is not affiliated with, endorsed by or sponsored by Trendyol (trendyol.com). All trademarks belong to their owners.

## Quick start

### Python

```bash
pip install "git+https://github.com/maviapi-sdks/trendyol-unofficial-sdk#subdirectory=python"
```

```python
from trendyol_sdk import TrendyolClient

client = TrendyolClient()  # or TrendyolClient("mvk_live_...")
result = client.search_products(q="telefon")
print(result)
```

### JavaScript / TypeScript

```bash
npm install github:maviapi-sdks/trendyol-unofficial-sdk
```

```javascript
import { TrendyolClient } from "trendyol-unofficial-sdk";

const client = new TrendyolClient(); // or new TrendyolClient({ apiKey: "mvk_live_..." })
const result = await client.searchProducts({ q: "telefon" });
console.log(result);
```

### Go

```bash
go get github.com/maviapi-sdks/trendyol-unofficial-sdk
```

```go
package main

import (
	"context"
	"fmt"
	"log"

	trendyol "github.com/maviapi-sdks/trendyol-unofficial-sdk"
)

func main() {
	client := trendyol.New("") // or trendyol.New("mvk_live_...")
	result, err := client.SearchProducts(context.Background(), trendyol.Params{"q": "telefon"})
	if err != nil {
		log.Fatal(err)
	}
	fmt.Println(string(result))
}
```

### PHP

```bash
composer config repositories.trendyol-unofficial-sdk vcs https://github.com/maviapi-sdks/trendyol-unofficial-sdk
composer require maviapi-sdks/trendyol-unofficial-sdk:dev-main
```

```php
<?php

require 'vendor/autoload.php';

use TrendyolSdk\TrendyolClient;

$client = new TrendyolClient(); // or new TrendyolClient('mvk_live_...')
$result = $client->searchProducts(q: 'telefon');
print_r($result);
```

### Ruby

```ruby
# Gemfile
gem "trendyol_sdk", git: "https://github.com/maviapi-sdks/trendyol-unofficial-sdk", branch: "main"
```

```ruby
require "trendyol_sdk"

client = TrendyolSdk::Client.new # or TrendyolSdk::Client.new(api_key: "mvk_live_...")
result = client.search_products(q: "telefon")
puts result
```

### Java

```xml
<!-- pom.xml: the JitPack repository, then the dependency -->
<repository>
  <id>jitpack.io</id>
  <url>https://jitpack.io</url>
</repository>

<dependency>
  <groupId>com.github.maviapi-sdks</groupId>
  <artifactId>trendyol-unofficial-sdk</artifactId>
  <version>main-SNAPSHOT</version>
</dependency>
```

The client is one file with no dependencies, so you can also copy [`TrendyolClient.java`](java/src/main/java/com/maviapi/trendyol/TrendyolClient.java) into your project.

```java
import com.maviapi.trendyol.TrendyolClient;
import java.util.Map;

public class Example {
    public static void main(String[] args) {
        TrendyolClient client = new TrendyolClient(); // or new TrendyolClient("mvk_live_...")
        String json = client.searchProducts(Map.of("q", "telefon"));
        System.out.println(json);
    }
}
```

### C#

```bash
git clone https://github.com/maviapi-sdks/trendyol-unofficial-sdk
dotnet add reference trendyol-unofficial-sdk/csharp/TrendyolSdk.csproj
```

The client is one file with no dependencies, so you can also copy [`TrendyolClient.cs`](csharp/TrendyolClient.cs) into your project.

```csharp
using TrendyolSdk;

var client = new TrendyolClient(); // or new TrendyolClient("mvk_live_...")
var result = await client.SearchProductsAsync(new Dictionary<string, object?> { ["q"] = "telefon" });
Console.WriteLine(result);
```

## Endpoints

| Endpoint | What it returns | Credits per call |
|---|---|---|
| [`GET /get_categories`](#get-get_categories) | Trendyol product categories, for browsing with search_products(category_ids=...). | 5 |
| [`GET /get_product`](#get-get_product) | Full details of one Trendyol product. | 5 |
| [`GET /get_product_questions`](#get-get_product_questions) | Answered customer questions about a Trendyol product (questions buyers asked and the seller's answers). | 5 |
| [`GET /get_product_reviews`](#get-get_product_reviews) | Customer reviews of one Trendyol product, with the rating summary. | 5 |
| [`GET /get_search_filters`](#get-get_search_filters) | Filters available for a search or category listing, with ids and product counts, to feed search_products. | 5 |
| [`GET /search_products`](#get-search_products) | Search or browse Trendyol products; 36 cards per page (fewer if sponsored ones are dropped). | 5 |

Try each one in the browser on the [Trendyol API page](https://maviapi.com/apis/trendyol?utm_source=github&utm_medium=readme&utm_campaign=sdk-trendyol).

## Authentication

A client takes the key you give it. With none, it reads the `MAVIAPI_API_KEY` environment variable, and then uses the shared demo key (30 requests a minute and 300 a day per network). To get your own, [sign up](https://maviapi.com/sign-up?utm_source=github&utm_medium=readme&utm_campaign=sdk-trendyol) and create a key on the [keys page](https://maviapi.com/dashboard/keys). A successful request uses the credits its endpoint lists; a failed request is free. Plans are on the [pricing page](https://maviapi.com/pricing?utm_source=github&utm_medium=readme&utm_campaign=sdk-trendyol).

## Errors

A request the API answers with an error status raises an `ApiError` (in Go, returns an `*Error`) with the HTTP status, a machine-readable code and a message. In Java it carries the status and the response body.

| Status | Code | Meaning |
|---|---|---|
| 400 | `bad_request` | A parameter is missing or cannot be used (`bad_request`), or, with the `x-maviapi-strict: 1` request header, a query param the operation does not take was sent (`unknown_param`, with the names in `params`). |
| 401 | `missing_api_key` | No API key was sent, or the key is invalid or revoked (`missing_api_key`, `invalid_api_key`). |
| 402 | `credit_limit_reached` | The plan's credits for this period are used up. |
| 403 | `account_banned` | The account that owns the key is suspended. |
| 410 | `cursor_expired` | The stored copy of the list this cursor walks is gone. Start the list again without cursor. |
| 429 | `rate_limited` | Too many requests for this key (`rate_limited`), or too many at once for its plan (`concurrency_limited`). Wait the number of seconds in `Retry-After`. |
| 502 | `scrape_failed` | The source site could not be read this time. Retrying later usually works. |

## Endpoint reference

Base URL: `https://api.maviapi.com/v1/sites/trendyol`. API version 2026-12-02. The same contract is in [`openapi.json`](openapi.json).

### `GET /get_categories`

Trendyol product categories, for browsing with search_products(category_ids=...).

Returns {parent_id, categories:[{id, name, product_count}]} (product_count is null for main departments).

Each successful request uses 5 credits.

An answer is kept up to 6 hours and given again to the same request; `age` (or the `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or `max_age=0` to read the site now.

Methods: `get_categories` (Python, Ruby) · `getCategories` (JavaScript/TypeScript, PHP, Java) · `GetCategories` (Go) · `GetCategoriesAsync` (C#)

Parameters:

- `parent_id` (integer, optional): 0 = the main departments; otherwise a category id, whose sub-categories are returned with their current product counts. Example: `0`.
- `q` (string, optional): optional search text; with parent_id=0 it returns the categories that match this search instead.
- `fields` (string, optional): Row fields to keep in a list answer, comma separated (at most 50). A dot reaches into an object, or into each object of an array (venue.city). A name no row has is a 400 that lists the fields a row has.
- `cursor` (string, optional): pagination.next_cursor of the previous page, sent with the same other params: the next page of the same stored copy of the list, so a walk never skips or repeats a row when the cache refreshes or the site reorders. A cursor for other params is 400 invalid_cursor; a copy that is gone is 410 cursor_expired (start again without cursor).
- `max_age` (integer, optional): Serve a stored answer only when it was read at most this many seconds ago (0 to 86400); older, the site is read again. Without it a stored answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is refresh=true. Any other value is 400 invalid_max_age.

<details>
<summary>Example response</summary>

```json
{
  "parent_id": 0,
  "categories": [
    {
      "id": 82,
      "name": "Giyim",
      "product_count": null
    }
  ],
  "pagination": {
    "count": null,
    "has_more": null,
    "next_cursor": null
  },
  "fetched_at": "2026-11-25T09:30:00.000Z",
  "age": 0
}
```

</details>

### `GET /get_product`

Full details of one Trendyol product.

Returns {id, name, url, brand, category, category_path, web_category_path, images, rating, rating_count, review_count, favorite_count, in_stock, price, selling_price, original_price, discount_percent, currency, seller:{id, name, official_name, city, score}, free_shipping, variants:[{item_number, value, in_stock, price, barcode}], slicing_attributes, attributes{name: value}, other_sellers:[{id, name, score, price, free_shipping}], promotions, product_group_id, product_code, description, description_images}. description is null when the product has none (or it could not be loaded).

Each successful request uses 5 credits.

An answer is kept up to 6 hours and given again to the same request; `age` (or the `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or `max_age=0` to read the site now.

Methods: `get_product` (Python, Ruby) · `getProduct` (JavaScript/TypeScript, PHP, Java) · `GetProduct` (Go) · `GetProductAsync` (C#)

Parameters:

- `product_id` (integer, optional): the product (content) id, as returned in `id` by search_products / list_products, or the number after "-p-" in a trendyol.com product URL. Example: `1175412466`.
- `merchant_id` (integer, optional): optional seller id to show that seller's offer; 0 = the default (buy-box) seller. Example: `0`.
- `include_description` (boolean, optional): also return the seller's rich description as plain text plus its images. Example: `true`.
- `max_age` (integer, optional): Serve a stored answer only when it was read at most this many seconds ago (0 to 86400); older, the site is read again. Without it a stored answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is refresh=true. Any other value is 400 invalid_max_age.

<details>
<summary>Example response</summary>

```json
{
  "id": 1175412466,
  "name": "REDMI A7 Pro 4GB+128GB Mavi (Xiaomi Türkiye Garantili)",
  "url": "https://www.trendyol.com/xiaomi/redmi-a7-pro-4gb-128gb-mavi-xiaomi-turkiye-garantili-p-1175412466",
  "product_code": "P25A",
  "product_group_id": 902855791,
  "brand": "Xiaomi",
  "brand_id": 101939,
  "category": "Android Cep Telefonu",
  "category_id": 164461,
  "category_path": "Elektronik/Telefon/Akıllı Cep Telefonu/Android Cep Telefonu",
  "web_category_path": [
    {
      "id": 104024,
      "name": "Elektronik"
    }
  ],
  "images": [
    "https://cdn.dsmcdn.com/ty1939/prod/QC_PREP/20260724/12/b052b8d8-b442-3640-b1b2-95106a5627d6/1_org_zoom.jpg"
  ],
  "rating": 4.14,
  "rating_count": 29,
  "review_count": 11,
  "favorite_count": 4616,
  "in_stock": true,
  "price": 10999,
  "selling_price": 10999,
  "original_price": 10999,
  "discount_percent": 0,
  "currency": "TRY",
  "seller": {
    "id": 968,
    "name": "Trendyol",
    "official_name": "DSM GRUP DANIŞMANLIK İLETİŞİM VE SATIŞ TİCARET ANONİM ŞİRKETİ",
    "city": "İstanbul",
    "score": 9.3
  },
  "free_shipping": false,
  "variants": [
    {
      "item_number": 1647276367,
      "value": "",
      "in_stock": true,
      "price": 10999,
      "barcode": "6932554497149"
    }
  ],
  "slicing_attributes": {
    "DsmColor": "Mavi",
    "Internal Memory": "128 GB"
  },
  "attributes": {
    "Ön Kamera Çözünürlüğü": "8 MP",
    "Dahili Hafıza": "128 GB",
    "Garanti Tipi": "Xiaomi Türkiye Garantili",
    "Kamera Çözünürlüğü": "13 MP",
    "RAM Kapasitesi": "4 GB",
    "Mobil Bağlantı Hızı": "4G",
    "Suya/Toza Dayanıklılık": "Yok",
    "Yüz Tanıma": "Var",
    "Kulaklık Girişi": "3.5 mm",
    "Ana Kamera Flaş": "Var",
    "Batarya Kapasitesi Aralığı": "6000-7000 mAh",
    "Dokunmatik Ekran": "Var",
    "Ön Kamera Flaş": "Var",
    "Şarj Hızı": "10-20 W",
    "Ekran Boyutu": "6 - 8 inç",
    "Ekran Cinsi": "LCD",
    "Ekran Boyut Aralığı": "6.5'' - 7''",
    "Ekran Yenileme Hızı": "120 Hz",
    "Pil Gücü (mAh)": "6000",
    "Cep Telefonu Modeli": "Xiaomi Redmi A7 Pro",
    "Ön Kamera Sayısı": "1",
    "Ön Kamera Çözünürlük Aralığı": "5 - 10 MP",
    "Görüntü Teknolojisi": "LCD",
    "Arka Kamera Sayısı": "2",
    "İşletim Sistemi": "Android",
    "Çift Hat": "Var",
    "Kablosuz Şarj": "Yok",
    "Garanti Süresi": "2 Yıl",
    "Ana Kamera Çözünürlük Aralığı": "10 - 15 MP",
    "Renk": "Mavi",
    "NFC": "Yok",
    "Parmak İzi Okuyucu": "Var",
    "Yapay Zeka": "Var",
    "Menşei": "CN",
    "Tamir Edilebilirlik": "Yetkili Servis ile Tamiri Gerekir."
  },
  "other_sellers": [
    {
      "id": 104870,
      "name": "BittiBitiyor",
      "score": 9.5,
      "price": 11328,
      "free_shipping": true
    }
  ],
  "promotions": [
    null
  ],
  "description": null,
  "description_images": [
    "https://cdn.dsmcdn.com/brandcenter/temp-content-images/145/1d250fe2-3582-4c41-a2ce-c86b5f63fed8.jpg"
  ],
  "fetched_at": "2026-11-25T09:30:00.000Z",
  "age": 0
}
```

</details>

### `GET /get_product_questions`

Answered customer questions about a Trendyol product (questions buyers asked and the seller's answers).

Returns {product_id, page, total_pages, total, questions:[{id, question, asked_by, asked_at (ISO UTC), answer, seller, seller_id, answered_in}]}.

Each successful request uses 5 credits.

An answer is kept up to 6 hours and given again to the same request; `age` (or the `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or `max_age=0` to read the site now.

Methods: `get_product_questions` (Python, Ruby) · `getProductQuestions` (JavaScript/TypeScript, PHP, Java) · `GetProductQuestions` (Go) · `GetProductQuestionsAsync` (C#)

Parameters:

- `product_id` (integer, optional): product id from search_products / get_product. Example: `975557855`.
- `page` (integer, optional): 1-based page number. Example: `1`.
- `page_size` (integer, optional): questions per page (1-50). Example: `10`.
- `seller_id` (integer, optional): only questions answered by this seller; 0 = all sellers. Example: `0`.
- `fields` (string, optional): Row fields to keep in a list answer, comma separated (at most 50). A dot reaches into an object, or into each object of an array (venue.city). A name no row has is a 400 that lists the fields a row has.
- `cursor` (string, optional): pagination.next_cursor of the previous page, sent with the same other params: the next page of the same stored copy of the list, so a walk never skips or repeats a row when the cache refreshes or the site reorders. A cursor for other params is 400 invalid_cursor; a copy that is gone is 410 cursor_expired (start again without cursor).
- `max_age` (integer, optional): Serve a stored answer only when it was read at most this many seconds ago (0 to 86400); older, the site is read again. Without it a stored answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is refresh=true. Any other value is 400 invalid_max_age.

<details>
<summary>Example response</summary>

```json
{
  "product_id": 975557855,
  "page": 1,
  "total_pages": 12,
  "total": 116,
  "questions": [
    {
      "id": 467267046,
      "question": "Merhabalar, ürüne hey şunu ara gibi seslendiğimizde arama yapıyor mu ? Babaanneme alacağım öyle bir özellik olması gerek",
      "asked_by": "**** ****",
      "asked_at": "2026-11-17T18:48:32.234000+00:00",
      "answer": "Merhaba detaylı bilgimiz yoktur",
      "seller": "TEKYILDIZ",
      "seller_id": 628292,
      "answered_in": "46 dakika içinde cevaplandı."
    }
  ],
  "pagination": {
    "count": null,
    "has_more": null,
    "next_cursor": null
  },
  "fetched_at": "2026-11-25T09:30:00.000Z",
  "age": 0
}
```

</details>

### `GET /get_product_reviews`

Customer reviews of one Trendyol product, with the rating summary.

Returns {product_id, page, total_pages, average_rating, rating_count, review_count, rating_counts{star: n}, topics:[{name, count}], reviews:[{id, rating, comment, author, created_at (ISO UTC), likes, seller, media:[url], trusted}]}.

Each successful request uses 5 credits.

An answer is kept up to 6 hours and given again to the same request; `age` (or the `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or `max_age=0` to read the site now.

Methods: `get_product_reviews` (Python, Ruby) · `getProductReviews` (JavaScript/TypeScript, PHP, Java) · `GetProductReviews` (Go) · `GetProductReviewsAsync` (C#)

Parameters:

- `product_id` (integer, optional): product id from search_products / get_product. Example: `975557855`.
- `page` (integer, optional): 1-based page number. Example: `1`.
- `page_size` (integer, optional): reviews per page (1-50). Example: `20`.
- `sort` (string, optional): recommended (site default) | newest | oldest. Example: `recommended`.
- `rating` (integer, optional): only reviews with this star rating (1-5); 0 = all. Example: `0`.
- `with_media` (boolean, optional): only reviews that have photos/videos. Example: `false`.
- `max_age` (integer, optional): Serve a stored answer only when it was read at most this many seconds ago (0 to 86400); older, the site is read again. Without it a stored answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is refresh=true. Any other value is 400 invalid_max_age.

<details>
<summary>Example response</summary>

```json
{
  "product_id": 975557855,
  "page": 1,
  "total_pages": 8,
  "average_rating": 4.5,
  "rating_count": 327,
  "review_count": 141,
  "rating_counts": {
    "1": 25,
    "2": 7,
    "3": 14,
    "4": 22,
    "5": 259
  },
  "topics": [
    {
      "name": "tümü",
      "count": 141
    }
  ],
  "reviews": [
    {
      "id": 606339765,
      "rating": 5,
      "comment": "Samsung kalitesi gayet güzel oğlumu aldım İnşallah iyi günlerde kullansın",
      "author": "M** U** U**",
      "created_at": "2026-01-21T14:08:17.758000+00:00",
      "likes": 0,
      "seller": "BittiBitiyor",
      "media": [
        "https://cdn.dsmcdn.com/mnresize/-/820/prod-product-review-media_1768435207133/img/2019922/2020919/2040859/975557855/52186572-1769004496970.jpeg"
      ],
      "trusted": true
    }
  ],
  "fetched_at": "2026-11-25T09:30:00.000Z",
  "age": 0
}
```

</details>

### `GET /get_search_filters`

Filters available for a search or category listing, with ids and product counts, to feed search_products.

Returns {total, filters:[{title, type, param, attribute_id, values:[{id, name, count, selected}]}]}. `param` names the search_products argument to use: brand_ids, category_ids, gender_ids, color_ids, min_rating, price (use the "min-max" id with min_price/max_price), merchant_badge, tag, toggle, or attributes (pass "attribute_id|value id"). Groups with param "toggle", "tag", "merchant_badge" or "variants" (sizes) are informational only: search_products has no argument for them.

Each successful request uses 5 credits.

An answer is kept up to 6 hours and given again to the same request; `age` (or the `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or `max_age=0` to read the site now.

Methods: `get_search_filters` (Python, Ruby) · `getSearchFilters` (JavaScript/TypeScript, PHP, Java) · `GetSearchFilters` (Go) · `GetSearchFiltersAsync` (C#)

Parameters:

- `q` (string, optional): search text ("" to browse by category_ids / brand_ids alone). Example: `telefon`.
- `category_ids` (string, optional): optional comma-separated ids to narrow the context (same as search_products).
- `brand_ids` (string, optional): optional comma-separated ids to narrow the context (same as search_products).
- `max_values` (integer, optional): maximum values returned per filter group (0 = all). Example: `50`.
- `fields` (string, optional): Row fields to keep in a list answer, comma separated (at most 50). A dot reaches into an object, or into each object of an array (venue.city). A name no row has is a 400 that lists the fields a row has.
- `cursor` (string, optional): pagination.next_cursor of the previous page, sent with the same other params: the next page of the same stored copy of the list, so a walk never skips or repeats a row when the cache refreshes or the site reorders. A cursor for other params is 400 invalid_cursor; a copy that is gone is 410 cursor_expired (start again without cursor).
- `max_age` (integer, optional): Serve a stored answer only when it was read at most this many seconds ago (0 to 86400); older, the site is read again. Without it a stored answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is refresh=true. Any other value is 400 invalid_max_age.

<details>
<summary>Example response</summary>

```json
{
  "query": "telefon",
  "total": 100000,
  "filters": [
    {
      "title": "Avantajlı Ürünler",
      "type": "Tag",
      "param": "tag",
      "attribute_id": null,
      "values": [
        {
          "id": "kirmizi_kampanya_urunu",
          "name": "Süper Avantajlı Ürün",
          "count": 63466,
          "selected": false
        }
      ]
    }
  ],
  "pagination": {
    "count": null,
    "has_more": null,
    "next_cursor": null
  },
  "fetched_at": "2026-11-25T09:30:00.000Z",
  "age": 0
}
```

</details>

### `GET /search_products`

Search or browse Trendyol products; 36 cards per page (fewer if sponsored ones are dropped).

Filters (ids come from get_search_filters):

Returns {query, title, page, sort, total, total_text, has_next, next_cursor, applied_filters, products:[{id, name, brand, official_seller, category, price, original_price, discount_percent, promotions, currency, rating, rating_count, image, images, url, merchant_id, group_id, free_shipping, attributes, sponsored}]}. total is capped at 100000 by the site. Use a product's id with get_product.

Each successful request uses 5 credits.

An answer is kept up to 6 hours and given again to the same request; `age` (or the `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or `max_age=0` to read the site now.

Methods: `search_products` (Python, Ruby) · `searchProducts` (JavaScript/TypeScript, PHP, Java) · `SearchProducts` (Go) · `SearchProductsAsync` (C#)

Parameters:

- `q` (string, optional): search text (Turkish works best, e.g. "telefon", "elbise", "kulaklık"). May be empty ("") when browsing by category_ids / brand_ids / merchant_id alone. Example: `telefon`.
- `page` (integer, optional): 1-based page number (check has_next). Example: `1`.
- `sort` (string, optional): relevance | price_asc | price_desc | newest | best_seller | most_favourite | most_rated. Example: `relevance`.
- `include_sponsored` (boolean, optional): keep sponsored (ad) product cards, flagged with sponsored=true. Example: `true`.
- `brand_ids` (string, optional): comma-separated brand ids, e.g. "794" (Samsung) or "794,101470".
- `category_ids` (string, optional): comma-separated category ids, e.g. "103498" (Cep Telefonu).
- `min_price` (number, optional): price range in TL (0 = no bound). Example: `0`.
- `max_price` (number, optional): price range in TL (0 = no bound). Example: `0`.
- `min_rating` (number, optional): minimum product rating, one of 3, 4, 4.5. Example: `0`.
- `free_shipping` (boolean, optional): only products with free shipping. Example: `false`.
- `merchant_id` (integer, optional): only products sold by this seller id (e.g. 968 = Trendyol). Example: `0`.
- `gender_ids` (string, optional): comma-separated, 1 = women, 2 = men, 3 = kids.
- `color_ids` (string, optional): comma-separated colour ids (e.g. 3 = white/Beyaz).
- `attributes` (string, optional): "attributeId|valueId", e.g. "523|24664" (RAM = 4 GB); repeat values as "523|24664,24665".
- `fields` (string, optional): Row fields to keep in a list answer, comma separated (at most 50). A dot reaches into an object, or into each object of an array (venue.city). A name no row has is a 400 that lists the fields a row has.
- `cursor` (string, optional): pagination.next_cursor of the previous page, sent with the same other params: the next page of the same stored copy of the list, so a walk never skips or repeats a row when the cache refreshes or the site reorders. A cursor for other params is 400 invalid_cursor; a copy that is gone is 410 cursor_expired (start again without cursor).
- `max_age` (integer, optional): Serve a stored answer only when it was read at most this many seconds ago (0 to 86400); older, the site is read again. Without it a stored answer is served up to the operation's x-maviapi-stored-for seconds old. 0 is refresh=true. Any other value is 400 invalid_max_age.

<details>
<summary>Example response</summary>

```json
{
  "query": "telefon",
  "title": "telefon",
  "page": 1,
  "sort": "relevance",
  "total": 100000,
  "total_text": "100.000+",
  "has_next": true,
  "next_cursor": "Product_29,Ads_9,LastAdSlot_7",
  "applied_filters": [
    null
  ],
  "products": [
    {
      "id": 1175412466,
      "name": "REDMI A7 Pro 4GB+128GB Mavi (Xiaomi Türkiye Garantili)",
      "brand": "Xiaomi",
      "official_seller": true,
      "category": "Android Cep Telefonu",
      "price": 10999,
      "original_price": null,
      "discount_percent": null,
      "promotions": [
        null
      ],
      "currency": "TL",
      "rating": 4.14,
      "rating_count": 29,
      "image": "https://cdn.dsmcdn.com/mnresize/400/-/ty1939/prod/QC_PREP/20260724/12/b052b8d8-b442-3640-b1b2-95106a5627d6/1_org_zoom.jpg",
      "images": [
        "https://cdn.dsmcdn.com/mnresize/400/-/ty1939/prod/QC_PREP/20260724/12/b052b8d8-b442-3640-b1b2-95106a5627d6/1_org_zoom.jpg"
      ],
      "url": "https://www.trendyol.com/xiaomi/redmi-a7-pro-4gb-128gb-mavi-xiaomi-turkiye-garantili-p-1175412466?boutiqueId=689770&merchantId=968",
      "merchant_id": 968,
      "group_id": 902855791,
      "free_shipping": false,
      "attributes": {
        "Kamera Çözünürlüğü": "13 MP",
        "RAM Kapasitesi": "4 GB"
      },
      "sponsored": false
    }
  ],
  "pagination": {
    "count": null,
    "has_more": null,
    "next_cursor": null
  },
  "fetched_at": "2026-11-25T09:30:00.000Z",
  "age": 0
}
```

</details>

## More

- [Trendyol API page](https://maviapi.com/apis/trendyol?utm_source=github&utm_medium=readme&utm_campaign=sdk-trendyol): live examples and the changelog.
- [OpenAPI document](https://api.maviapi.com/v1/apis/trendyol/openapi.json) and [Postman collection](https://api.maviapi.com/v1/apis/trendyol/postman.json).
- [maviapi MCP server](https://maviapi.com/docs#mcp): the same API as tools for Claude, Cursor and other AI agents.
- [All maviapi APIs](https://maviapi.com/apis?utm_source=github&utm_medium=readme&utm_campaign=sdk-trendyol). Need a website that is not there? [Ask for it](https://maviapi.com/?utm_source=github&utm_medium=readme&utm_campaign=sdk-trendyol) and get an API for it.

Other unofficial SDKs: [A101](https://github.com/maviapi-sdks/a101-unofficial-sdk) · [Airbnb](https://github.com/maviapi-sdks/airbnb-unofficial-sdk) · [Amazon Türkiye](https://github.com/maviapi-sdks/amazon-tr-unofficial-sdk) · [Booking.com](https://github.com/maviapi-sdks/booking-unofficial-sdk) · [Brave Search](https://github.com/maviapi-sdks/search-brave-unofficial-sdk) · [Bubilet](https://github.com/maviapi-sdks/bubilet-unofficial-sdk) · [FlightList](https://github.com/maviapi-sdks/flightlist-unofficial-sdk) · [GetYourGuide](https://github.com/maviapi-sdks/getyourguide-unofficial-sdk) · [Google Maps](https://github.com/maviapi-sdks/google-maps-unofficial-sdk) · [Google Search](https://github.com/maviapi-sdks/google-search-unofficial-sdk) · [Hepsiburada](https://github.com/maviapi-sdks/hepsiburada-unofficial-sdk) · [Instagram](https://github.com/maviapi-sdks/instagram-unofficial-sdk) · [Kiwi.com](https://github.com/maviapi-sdks/kiwi-unofficial-sdk) · [Madrid Cultural Agenda](https://github.com/maviapi-sdks/madrid-cultural-agenda-unofficial-sdk) · [MarineTraffic](https://github.com/maviapi-sdks/marinetraffic-unofficial-sdk) · [Speedtest](https://github.com/maviapi-sdks/speedtest-unofficial-sdk) · [Trainline](https://github.com/maviapi-sdks/trainline-unofficial-sdk) · [Tripadvisor](https://github.com/maviapi-sdks/tripadvisor-unofficial-sdk) · [Yemeksepeti](https://github.com/maviapi-sdks/yemeksepeti-unofficial-sdk) · [YouTube](https://github.com/maviapi-sdks/youtube-unofficial-sdk)

## License

MIT. See [LICENSE](LICENSE).
