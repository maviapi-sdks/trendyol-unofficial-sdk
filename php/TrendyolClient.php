<?php

// Unofficial Trendyol API client for PHP.
// Not affiliated with Trendyol. Endpoint reference: https://maviapi.com/apis/trendyol

declare(strict_types=1);

namespace TrendyolSdk;

/** An error status answered by the API. */
class ApiError extends \RuntimeException
{
    public function __construct(
        public readonly int $status,
        public readonly string $errorCode,
        string $message,
    ) {
        parent::__construct("$status $errorCode: $message", $status);
    }
}

class TrendyolClient
{
    public const DEMO_KEY = 'mvk_test_playground_5f3c1a8d';

    private string $apiKey;
    private string $baseUrl;

    /**
     * With no $apiKey it uses the MAVIAPI_API_KEY environment variable, then the
     * shared demo key.
     */
    public function __construct(?string $apiKey = null, ?string $baseUrl = null, private int $timeout = 120)
    {
        $this->apiKey = $apiKey ?: (getenv('MAVIAPI_API_KEY') ?: self::DEMO_KEY);
        $root = $baseUrl ?: (getenv('MAVIAPI_BASE_URL') ?: 'https://api.maviapi.com');
        $this->baseUrl = rtrim($root, '/') . '/v1/sites/trendyol';
    }

    /**
     * Trendyol product categories, for browsing with search_products(category_ids=...).
     *
     * Returns {parent_id, categories:[{id, name, product_count}]} (product_count is null
     * for main departments).
     *
     * Each successful request uses 5 credits.
     *
     * An answer is kept up to 6 hours and given again to the same request; `age` (or the
     * `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
     * `max_age=0` to read the site now.
     *
     * Parameters:
     *   $parent_id (integer): 0 = the main departments; otherwise a category id, whose
     *     sub-categories are returned with their current product counts
     *   $q (string): optional search text; with parent_id=0 it returns the categories
     *     that match this search instead
     *   $fields (string): Row fields to keep in a list answer, comma separated (at most
     *     50). A dot reaches into an object, or into each object of an array (venue.city).
     *     A name no row has is a 400 that lists the fields a row has
     *   $cursor (string): pagination.next_cursor of the previous page, sent with the
     *     same other params: the next page of the same stored copy of the list, so a walk
     *     never skips or repeats a row when the cache refreshes or the site reorders. A
     *     cursor for other params is 400 invalid_cursor; a copy that is gone is 410
     *     cursor_expired (start again without cursor)
     *   $max_age (integer): Serve a stored answer only when it was read at most this
     *     many seconds ago (0 to 86400); older, the site is read again. Without it a
     *     stored answer is served up to the operation's x-maviapi-stored-for seconds old.
     *     0 is refresh=true. Any other value is 400 invalid_max_age
     *
     * @return array<string, mixed>
     */
    public function getCategories(?int $parent_id = null, ?string $q = null, ?string $fields = null, ?string $cursor = null, ?int $max_age = null): array
    {
        return $this->get('/get_categories', ['parent_id' => $parent_id, 'q' => $q, 'fields' => $fields, 'cursor' => $cursor, 'max_age' => $max_age]);
    }

    /**
     * Full details of one Trendyol product.
     *
     * Returns {id, name, url, brand, category, category_path, web_category_path, images,
     * rating, rating_count, review_count, favorite_count, in_stock, price, selling_price,
     * original_price, discount_percent, currency, seller:{id, name, official_name, city,
     * score}, free_shipping, variants:[{item_number, value, in_stock, price, barcode}],
     * slicing_attributes, attributes{name: value}, other_sellers:[{id, name, score, price,
     * free_shipping}], promotions, product_group_id, product_code, description,
     * description_images}. description is null when the product has none (or it could not
     * be loaded).
     *
     * Each successful request uses 5 credits.
     *
     * An answer is kept up to 6 hours and given again to the same request; `age` (or the
     * `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
     * `max_age=0` to read the site now.
     *
     * Parameters:
     *   $product_id (integer): the product (content) id, as returned in `id` by
     *     search_products / list_products, or the number after "-p-" in a trendyol.com
     *     product URL
     *   $merchant_id (integer): optional seller id to show that seller's offer; 0 = the
     *     default (buy-box) seller
     *   $include_description (boolean): also return the seller's rich description as
     *     plain text plus its images
     *   $max_age (integer): Serve a stored answer only when it was read at most this
     *     many seconds ago (0 to 86400); older, the site is read again. Without it a
     *     stored answer is served up to the operation's x-maviapi-stored-for seconds old.
     *     0 is refresh=true. Any other value is 400 invalid_max_age
     *
     * @return array<string, mixed>
     */
    public function getProduct(?int $product_id = null, ?int $merchant_id = null, ?bool $include_description = null, ?int $max_age = null): array
    {
        return $this->get('/get_product', ['product_id' => $product_id, 'merchant_id' => $merchant_id, 'include_description' => $include_description, 'max_age' => $max_age]);
    }

    /**
     * Answered customer questions about a Trendyol product (questions buyers asked and the
     * seller's answers).
     *
     * Returns {product_id, page, total_pages, total, questions:[{id, question, asked_by,
     * asked_at (ISO UTC), answer, seller, seller_id, answered_in}]}.
     *
     * Each successful request uses 5 credits.
     *
     * An answer is kept up to 6 hours and given again to the same request; `age` (or the
     * `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
     * `max_age=0` to read the site now.
     *
     * Parameters:
     *   $product_id (integer): product id from search_products / get_product
     *   $page (integer): 1-based page number
     *   $page_size (integer): questions per page (1-50)
     *   $seller_id (integer): only questions answered by this seller; 0 = all sellers
     *   $fields (string): Row fields to keep in a list answer, comma separated (at most
     *     50). A dot reaches into an object, or into each object of an array (venue.city).
     *     A name no row has is a 400 that lists the fields a row has
     *   $cursor (string): pagination.next_cursor of the previous page, sent with the
     *     same other params: the next page of the same stored copy of the list, so a walk
     *     never skips or repeats a row when the cache refreshes or the site reorders. A
     *     cursor for other params is 400 invalid_cursor; a copy that is gone is 410
     *     cursor_expired (start again without cursor)
     *   $max_age (integer): Serve a stored answer only when it was read at most this
     *     many seconds ago (0 to 86400); older, the site is read again. Without it a
     *     stored answer is served up to the operation's x-maviapi-stored-for seconds old.
     *     0 is refresh=true. Any other value is 400 invalid_max_age
     *
     * @return array<string, mixed>
     */
    public function getProductQuestions(?int $product_id = null, ?int $page = null, ?int $page_size = null, ?int $seller_id = null, ?string $fields = null, ?string $cursor = null, ?int $max_age = null): array
    {
        return $this->get('/get_product_questions', ['product_id' => $product_id, 'page' => $page, 'page_size' => $page_size, 'seller_id' => $seller_id, 'fields' => $fields, 'cursor' => $cursor, 'max_age' => $max_age]);
    }

    /**
     * Customer reviews of one Trendyol product, with the rating summary.
     *
     * Returns {product_id, page, total_pages, average_rating, rating_count, review_count,
     * rating_counts{star: n}, topics:[{name, count}], reviews:[{id, rating, comment,
     * author, created_at (ISO UTC), likes, seller, media:[url], trusted}]}.
     *
     * Each successful request uses 5 credits.
     *
     * An answer is kept up to 6 hours and given again to the same request; `age` (or the
     * `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
     * `max_age=0` to read the site now.
     *
     * Parameters:
     *   $product_id (integer): product id from search_products / get_product
     *   $page (integer): 1-based page number
     *   $page_size (integer): reviews per page (1-50)
     *   $sort (string): recommended (site default) | newest | oldest
     *   $rating (integer): only reviews with this star rating (1-5); 0 = all
     *   $with_media (boolean): only reviews that have photos/videos
     *   $max_age (integer): Serve a stored answer only when it was read at most this
     *     many seconds ago (0 to 86400); older, the site is read again. Without it a
     *     stored answer is served up to the operation's x-maviapi-stored-for seconds old.
     *     0 is refresh=true. Any other value is 400 invalid_max_age
     *
     * @return array<string, mixed>
     */
    public function getProductReviews(?int $product_id = null, ?int $page = null, ?int $page_size = null, ?string $sort = null, ?int $rating = null, ?bool $with_media = null, ?int $max_age = null): array
    {
        return $this->get('/get_product_reviews', ['product_id' => $product_id, 'page' => $page, 'page_size' => $page_size, 'sort' => $sort, 'rating' => $rating, 'with_media' => $with_media, 'max_age' => $max_age]);
    }

    /**
     * Filters available for a search or category listing, with ids and product counts, to
     * feed search_products.
     *
     * Returns {total, filters:[{title, type, param, attribute_id, values:[{id, name,
     * count, selected}]}]}. `param` names the search_products argument to use: brand_ids,
     * category_ids, gender_ids, color_ids, min_rating, price (use the "min-max" id with
     * min_price/max_price), merchant_badge, tag, toggle, or attributes (pass
     * "attribute_id|value id"). Groups with param "toggle", "tag", "merchant_badge" or
     * "variants" (sizes) are informational only: search_products has no argument for them.
     *
     * Each successful request uses 5 credits.
     *
     * An answer is kept up to 6 hours and given again to the same request; `age` (or the
     * `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
     * `max_age=0` to read the site now.
     *
     * Parameters:
     *   $q (string): search text ("" to browse by category_ids / brand_ids alone)
     *   $category_ids (string): optional comma-separated ids to narrow the context (same
     *     as search_products)
     *   $brand_ids (string): optional comma-separated ids to narrow the context (same as
     *     search_products)
     *   $max_values (integer): maximum values returned per filter group (0 = all)
     *   $fields (string): Row fields to keep in a list answer, comma separated (at most
     *     50). A dot reaches into an object, or into each object of an array (venue.city).
     *     A name no row has is a 400 that lists the fields a row has
     *   $cursor (string): pagination.next_cursor of the previous page, sent with the
     *     same other params: the next page of the same stored copy of the list, so a walk
     *     never skips or repeats a row when the cache refreshes or the site reorders. A
     *     cursor for other params is 400 invalid_cursor; a copy that is gone is 410
     *     cursor_expired (start again without cursor)
     *   $max_age (integer): Serve a stored answer only when it was read at most this
     *     many seconds ago (0 to 86400); older, the site is read again. Without it a
     *     stored answer is served up to the operation's x-maviapi-stored-for seconds old.
     *     0 is refresh=true. Any other value is 400 invalid_max_age
     *
     * @return array<string, mixed>
     */
    public function getSearchFilters(?string $q = null, ?string $category_ids = null, ?string $brand_ids = null, ?int $max_values = null, ?string $fields = null, ?string $cursor = null, ?int $max_age = null): array
    {
        return $this->get('/get_search_filters', ['q' => $q, 'category_ids' => $category_ids, 'brand_ids' => $brand_ids, 'max_values' => $max_values, 'fields' => $fields, 'cursor' => $cursor, 'max_age' => $max_age]);
    }

    /**
     * Search or browse Trendyol products; 36 cards per page (fewer if sponsored ones are
     * dropped).
     *
     * Filters (ids come from get_search_filters):
     *
     * Returns {query, title, page, sort, total, total_text, has_next, next_cursor,
     * applied_filters, products:[{id, name, brand, official_seller, category, price,
     * original_price, discount_percent, promotions, currency, rating, rating_count, image,
     * images, url, merchant_id, group_id, free_shipping, attributes, sponsored}]}. total
     * is capped at 100000 by the site. Use a product's id with get_product.
     *
     * Each successful request uses 5 credits.
     *
     * An answer is kept up to 6 hours and given again to the same request; `age` (or the
     * `Age` header) says how old it is. Send `max_age` in seconds for a younger one, or
     * `max_age=0` to read the site now.
     *
     * Parameters:
     *   $q (string): search text (Turkish works best, e.g. "telefon", "elbise",
     *     "kulaklık"). May be empty ("") when browsing by category_ids / brand_ids /
     *     merchant_id alone
     *   $page (integer): 1-based page number (check has_next)
     *   $sort (string): relevance | price_asc | price_desc | newest | best_seller |
     *     most_favourite | most_rated
     *   $include_sponsored (boolean): keep sponsored (ad) product cards, flagged with
     *     sponsored=true
     *   $brand_ids (string): comma-separated brand ids, e.g. "794" (Samsung) or
     *     "794,101470"
     *   $category_ids (string): comma-separated category ids, e.g. "103498" (Cep
     *     Telefonu)
     *   $min_price (number): price range in TL (0 = no bound)
     *   $max_price (number): price range in TL (0 = no bound)
     *   $min_rating (number): minimum product rating, one of 3, 4, 4.5
     *   $free_shipping (boolean): only products with free shipping
     *   $merchant_id (integer): only products sold by this seller id (e.g. 968 =
     *     Trendyol)
     *   $gender_ids (string): comma-separated, 1 = women, 2 = men, 3 = kids
     *   $color_ids (string): comma-separated colour ids (e.g. 3 = white/Beyaz)
     *   $attributes (string): "attributeId|valueId", e.g. "523|24664" (RAM = 4 GB);
     *     repeat values as "523|24664,24665"
     *   $fields (string): Row fields to keep in a list answer, comma separated (at most
     *     50). A dot reaches into an object, or into each object of an array (venue.city).
     *     A name no row has is a 400 that lists the fields a row has
     *   $cursor (string): pagination.next_cursor of the previous page, sent with the
     *     same other params: the next page of the same stored copy of the list, so a walk
     *     never skips or repeats a row when the cache refreshes or the site reorders. A
     *     cursor for other params is 400 invalid_cursor; a copy that is gone is 410
     *     cursor_expired (start again without cursor)
     *   $max_age (integer): Serve a stored answer only when it was read at most this
     *     many seconds ago (0 to 86400); older, the site is read again. Without it a
     *     stored answer is served up to the operation's x-maviapi-stored-for seconds old.
     *     0 is refresh=true. Any other value is 400 invalid_max_age
     *
     * @return array<string, mixed>
     */
    public function searchProducts(?string $q = null, ?int $page = null, ?string $sort = null, ?bool $include_sponsored = null, ?string $brand_ids = null, ?string $category_ids = null, ?float $min_price = null, ?float $max_price = null, ?float $min_rating = null, ?bool $free_shipping = null, ?int $merchant_id = null, ?string $gender_ids = null, ?string $color_ids = null, ?string $attributes = null, ?string $fields = null, ?string $cursor = null, ?int $max_age = null): array
    {
        return $this->get('/search_products', ['q' => $q, 'page' => $page, 'sort' => $sort, 'include_sponsored' => $include_sponsored, 'brand_ids' => $brand_ids, 'category_ids' => $category_ids, 'min_price' => $min_price, 'max_price' => $max_price, 'min_rating' => $min_rating, 'free_shipping' => $free_shipping, 'merchant_id' => $merchant_id, 'gender_ids' => $gender_ids, 'color_ids' => $color_ids, 'attributes' => $attributes, 'fields' => $fields, 'cursor' => $cursor, 'max_age' => $max_age]);
    }

    /**
     * @param array<string, scalar|null> $params
     * @return array<string, mixed>
     */
    private function get(string $path, array $params): array
    {
        $query = [];
        foreach ($params as $name => $value) {
            if ($value === null) {
                continue;
            }
            $text = is_bool($value) ? ($value ? 'true' : 'false') : (string) $value;
            $token = '{' . $name . '}';
            if (str_contains($path, $token)) {
                $path = str_replace($token, rawurlencode($text), $path);
            } else {
                $query[$name] = $text;
            }
        }
        $curl = curl_init($this->baseUrl . $path . ($query ? '?' . http_build_query($query) : ''));
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_USERAGENT => 'trendyol-unofficial-sdk/0.1.0 (php)',
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $this->apiKey, 'Accept: application/json'],
        ]);
        $body = curl_exec($curl);
        if ($body === false) {
            throw new ApiError(0, 'network_error', curl_error($curl));
        }
        $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        $data = json_decode($body, true);
        if ($status >= 400) {
            $detail = is_array($data) ? $data : [];
            throw new ApiError(
                $status,
                (string) ($detail['error'] ?? 'http_error'),
                (string) ($detail['message'] ?? substr($body, 0, 200)),
            );
        }
        return is_array($data) ? $data : [];
    }
}
