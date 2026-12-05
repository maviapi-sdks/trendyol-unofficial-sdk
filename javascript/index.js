// Unofficial Trendyol API client for JavaScript and TypeScript.
// Not affiliated with Trendyol. Endpoint reference: https://maviapi.com/apis/trendyol

export const DEMO_KEY = "mvk_test_playground_5f3c1a8d";

/** An error status answered by the API. */
export class ApiError extends Error {
  constructor(status, code, message) {
    super(`${status} ${code}: ${message}`);
    this.name = "ApiError";
    this.status = status;
    this.code = code;
  }
}

export class TrendyolClient {
  /**
   * With no apiKey it uses the MAVIAPI_API_KEY environment variable, then the
   * shared demo key.
   */
  constructor({ apiKey, baseUrl, timeout = 120_000, fetch: fetcher } = {}) {
    const env = globalThis.process?.env ?? {};
    this.apiKey = apiKey || env.MAVIAPI_API_KEY || DEMO_KEY;
    let root = baseUrl || env.MAVIAPI_BASE_URL || "https://api.maviapi.com";
    while (root.endsWith("/")) root = root.slice(0, -1);
    this.baseUrl = root + "/v1/sites/trendyol";
    this.timeout = timeout;
    this.fetch = fetcher ?? ((...args) => globalThis.fetch(...args));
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
   */
  getCategories(params = {}) {
    return this.request("/get_categories", params, []);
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
   */
  getProduct(params = {}) {
    return this.request("/get_product", params, []);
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
   */
  getProductQuestions(params = {}) {
    return this.request("/get_product_questions", params, []);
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
   */
  getProductReviews(params = {}) {
    return this.request("/get_product_reviews", params, []);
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
   */
  getSearchFilters(params = {}) {
    return this.request("/get_search_filters", params, []);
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
   */
  searchProducts(params = {}) {
    return this.request("/search_products", params, []);
  }

  /** GET one endpoint path. Parameters named in the path go there, the rest in the query. */
  async request(path, params = {}, required = []) {
    for (const name of required) {
      if (params[name] == null) throw new TypeError(`Missing required parameter: ${name}`);
    }
    const query = new URLSearchParams();
    for (const [name, value] of Object.entries(params)) {
      if (value == null) continue;
      const token = `{${name}}`;
      if (path.includes(token)) path = path.replace(token, encodeURIComponent(String(value)));
      else query.set(name, String(value));
    }
    const search = query.toString();
    const response = await this.fetch(this.baseUrl + path + (search ? `?${search}` : ""), {
      headers: {
        Authorization: `Bearer ${this.apiKey}`,
        Accept: "application/json",
        "User-Agent": "trendyol-unofficial-sdk/0.1.0 (javascript)",
      },
      signal: AbortSignal.timeout(this.timeout),
    });
    const text = await response.text();
    let body = null;
    try {
      body = JSON.parse(text);
    } catch {}
    if (!response.ok) {
      throw new ApiError(response.status, body?.error ?? "http_error", body?.message ?? text.slice(0, 200));
    }
    return body;
  }
}
