export declare const DEMO_KEY: string;

export interface ClientOptions {
  /** Your maviapi API key. Default: the MAVIAPI_API_KEY environment variable, then the shared demo key. */
  apiKey?: string;
  baseUrl?: string;
  /** Milliseconds. Default 120000. */
  timeout?: number;
  fetch?: typeof fetch;
}

/** An error status answered by the API. */
export declare class ApiError extends Error {
  status: number;
  code: string;
  constructor(status: number, code: string, message: string);
}

export interface GetCategoriesParams {
  "parent_id"?: number;
  "q"?: string;
  undefined?: string;
  undefined?: string;
  undefined?: string;
}

export interface GetProductParams {
  "product_id"?: number;
  "merchant_id"?: number;
  "include_description"?: boolean;
  undefined?: string;
}

export interface GetProductQuestionsParams {
  "product_id"?: number;
  "page"?: number;
  "page_size"?: number;
  "seller_id"?: number;
  undefined?: string;
  undefined?: string;
  undefined?: string;
}

export interface GetProductReviewsParams {
  "product_id"?: number;
  "page"?: number;
  "page_size"?: number;
  "sort"?: string;
  "rating"?: number;
  "with_media"?: boolean;
  undefined?: string;
}

export interface GetSearchFiltersParams {
  "q"?: string;
  "category_ids"?: string;
  "brand_ids"?: string;
  "max_values"?: number;
  undefined?: string;
  undefined?: string;
  undefined?: string;
}

export interface SearchProductsParams {
  "q"?: string;
  "page"?: number;
  "sort"?: string;
  "include_sponsored"?: boolean;
  "brand_ids"?: string;
  "category_ids"?: string;
  "min_price"?: number;
  "max_price"?: number;
  "min_rating"?: number;
  "free_shipping"?: boolean;
  "merchant_id"?: number;
  "gender_ids"?: string;
  "color_ids"?: string;
  "attributes"?: string;
  undefined?: string;
  undefined?: string;
  undefined?: string;
}

export declare class TrendyolClient {
  constructor(options?: ClientOptions);
  request(path: string, params?: Record<string, unknown>, required?: string[]): Promise<Record<string, any>>;
  /**
   * Trendyol product categories, for browsing with search_products(category_ids=...).
   *
   * parent_id: 0 = the main departments; otherwise a category id, whose sub-categories
   * are returned
   * with their current product counts.
   * q: optional search text; with parent_id=0 it returns the categories that match this
   * search instead.
   *
   * Returns {parent_id, categories:[{id, name, product_count}]} (product_count is null
   * for main departments).
   *
   * Each successful request uses 5 credits.
   *
   * Parameters:
   *   parent_id (integer)
   *   q (string)
   *   undefined (string)
   *   undefined (string)
   *   undefined (string)
   */
  getCategories(params?: GetCategoriesParams): Promise<Record<string, any>>;
  /**
   * Full details of one Trendyol product.
   *
   * product_id: the product (content) id, as returned in `id` by search_products /
   * list_products,
   * or the number after "-p-" in a trendyol.com product URL.
   * merchant_id: optional seller id to show that seller's offer; 0 = the default
   * (buy-box) seller.
   * include_description: also return the seller's rich description as plain text plus
   * its images.
   *
   * Returns {id, name, url, brand, category, category_path, web_category_path, images,
   * rating,
   * rating_count, review_count, favorite_count, in_stock, price, selling_price,
   * original_price,
   * discount_percent, currency, seller:{id, name, official_name, city, score},
   * free_shipping,
   * variants:[{item_number, value, in_stock, price, barcode}], slicing_attributes,
   * attributes{name: value},
   * other_sellers:[{id, name, score, price, free_shipping}], promotions,
   * product_group_id, product_code,
   * description, description_images}. description is null when the product has none (or
   * it could not be loaded).
   *
   * Each successful request uses 5 credits.
   *
   * Parameters:
   *   product_id (integer)
   *   merchant_id (integer)
   *   include_description (boolean)
   *   undefined (string)
   */
  getProduct(params?: GetProductParams): Promise<Record<string, any>>;
  /**
   * Answered customer questions about a Trendyol product (questions buyers asked and the
   * seller's answers).
   *
   * product_id: product id from search_products / get_product.
   * page: 1-based page number; page_size: questions per page (1-50).
   * seller_id: only questions answered by this seller; 0 = all sellers.
   *
   * Returns {product_id, page, total_pages, total, questions:[{id, question, asked_by,
   * asked_at (ISO UTC),
   * answer, seller, seller_id, answered_in}]}.
   *
   * Each successful request uses 5 credits.
   *
   * Parameters:
   *   product_id (integer)
   *   page (integer)
   *   page_size (integer)
   *   seller_id (integer)
   *   undefined (string)
   *   undefined (string)
   *   undefined (string)
   */
  getProductQuestions(params?: GetProductQuestionsParams): Promise<Record<string, any>>;
  /**
   * Customer reviews of one Trendyol product, with the rating summary.
   *
   * product_id: product id from search_products / get_product.
   * page: 1-based page number; page_size: reviews per page (1-50).
   * sort: recommended (site default) | newest | oldest.
   * rating: only reviews with this star rating (1-5); 0 = all.
   * with_media: only reviews that have photos/videos.
   *
   * Returns {product_id, page, total_pages, average_rating, rating_count, review_count,
   * rating_counts{star: n},
   * topics:[{name, count}], reviews:[{id, rating, comment, author, created_at (ISO UTC),
   * likes, seller,
   * media:[url], trusted}]}.
   *
   * Each successful request uses 5 credits.
   *
   * Parameters:
   *   product_id (integer)
   *   page (integer)
   *   page_size (integer)
   *   sort (string)
   *   rating (integer)
   *   with_media (boolean)
   *   undefined (string)
   */
  getProductReviews(params?: GetProductReviewsParams): Promise<Record<string, any>>;
  /**
   * Filters available for a search or category listing, with ids and product counts, to
   * feed search_products.
   *
   * q: search text ("" to browse by category_ids / brand_ids alone).
   * category_ids / brand_ids: optional comma-separated ids to narrow the context (same
   * as search_products).
   * max_values: maximum values returned per filter group (0 = all).
   *
   * Returns {total, filters:[{title, type, param, attribute_id, values:[{id, name,
   * count, selected}]}]}.
   * `param` names the search_products argument to use: brand_ids, category_ids,
   * gender_ids, color_ids,
   * min_rating, price (use the "min-max" id with min_price/max_price), merchant_badge,
   * tag, toggle,
   * or attributes (pass "attribute_id|value id"). Groups with param "toggle", "tag",
   * "merchant_badge"
   * or "variants" (sizes) are informational only: search_products has no argument for
   * them.
   *
   * Each successful request uses 5 credits.
   *
   * Parameters:
   *   q (string)
   *   category_ids (string)
   *   brand_ids (string)
   *   max_values (integer)
   *   undefined (string)
   *   undefined (string)
   *   undefined (string)
   */
  getSearchFilters(params?: GetSearchFiltersParams): Promise<Record<string, any>>;
  /**
   * Search or browse Trendyol products; 36 cards per page (fewer if sponsored ones are
   * dropped).
   *
   * q: search text (Turkish works best, e.g. "telefon", "elbise", "kulaklık"). May be
   * empty ("")
   * when browsing by category_ids / brand_ids / merchant_id alone.
   * page: 1-based page number (check has_next).
   * cursor: for gap-free paging, pass the previous response's next_cursor together with
   * page+1 (as the site's
   * infinite scroll does); without it, deep pages may skip or repeat a few organic
   * results.
   * sort: relevance | price_asc | price_desc | newest | best_seller | most_favourite |
   * most_rated.
   * include_sponsored: keep sponsored (ad) product cards, flagged with sponsored=true.
   * Filters (ids come from get_search_filters):
   * brand_ids: comma-separated brand ids, e.g. "794" (Samsung) or "794,101470".
   * category_ids: comma-separated category ids, e.g. "103498" (Cep Telefonu).
   * min_price / max_price: price range in TL (0 = no bound).
   * min_rating: minimum product rating, one of 3, 4, 4.5.
   * free_shipping: only products with free shipping.
   * merchant_id: only products sold by this seller id (e.g. 968 = Trendyol).
   * gender_ids: comma-separated, 1 = women, 2 = men, 3 = kids.
   * color_ids: comma-separated colour ids (e.g. 3 = white/Beyaz).
   * attributes: "attributeId|valueId", e.g. "523|24664" (RAM = 4 GB); repeat values as
   * "523|24664,24665".
   *
   * Returns {query, title, page, sort, total, total_text, has_next, next_cursor,
   * applied_filters, products:[{id, name, brand,
   * official_seller, category, price, original_price, discount_percent, promotions,
   * currency, rating,
   * rating_count, image, images, url, merchant_id, group_id, free_shipping, attributes,
   * sponsored}]}.
   * total is capped at 100000 by the site. Use a product's id with get_product.
   *
   * Each successful request uses 5 credits.
   *
   * Parameters:
   *   q (string)
   *   page (integer)
   *   sort (string)
   *   include_sponsored (boolean)
   *   brand_ids (string)
   *   category_ids (string)
   *   min_price (number)
   *   max_price (number)
   *   min_rating (number)
   *   free_shipping (boolean)
   *   merchant_id (integer)
   *   gender_ids (string)
   *   color_ids (string)
   *   attributes (string)
   *   undefined (string)
   *   undefined (string)
   *   undefined (string)
   */
  searchProducts(params?: SearchProductsParams): Promise<Record<string, any>>;
}
