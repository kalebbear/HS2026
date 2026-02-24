    <script id="instant-pages-js-before">
      window.FPConfig = {
        delay: 0,
        ignoreKeywords: [
          "\/wp-admin\r",
          "\/wp-login.php\r",
          "\/cart\r",
          "\/checkout\r",
          "add-to-cart\r",
          "logout\r",
          "#\r",
          "?\r",
          ".png\r",
          ".jpeg\r",
          ".jpg\r",
          ".gif\r",
          ".svg\r",
          ".webp",
        ],
        maxRPS: 0,
        hoverDelay: 50,
      };
    </script>
    <script
      src="synspace.com/app/plugins/clearfy_package/assets/js/instant-pages.min.js"
      id="instant-pages-js"
      defer
    ></script>
    <script
      data-no-optimize="1"
      data-no-minify="1"
      data-cfasync="false"
      src="synspace.com/app/cache/borlabs-cookie/1/borlabs-cookie-config-en.json.js"
      id="borlabs-cookie-config-js"
    ></script>
    <script
      src="synspace.com/app/themes/synspace/public/js/app.js"
      id="app/0-js"
    ></script>
    <script id="icwp-wpsf-notbot-js-extra">
      var shield_vars_notbot = {
        strings: {
          select_action: "Please select an action to perform.",
          are_you_sure: "Are you sure?",
          absolutely_sure: "Are you absolutely sure?",
        },
        comps: {
          notbot: {
            ajax: {
              not_bot: {
                action: "shield_action",
                ex: "capture_not_bot",
                exnonce: "082e5c3820",
                ajaxurl: "https:\/\/synspace.com\/wp\/wp-admin\/admin-ajax.php",
                _wpnonce: "ea6a1122fa",
                _rest_url:
                  "https:\/\/synspace.com\/wp-json\/shield\/v1\/action\/capture_not_bot?exnonce=082e5c3820&_wpnonce=ea6a1122fa",
              },
            },
            flags: { skip: false, required: true },
          },
        },
      };
    </script>
    <script
      src="synspace.com/app/plugins/wp-simple-firewall/assets/dist/shield-notbot.bundleb916.js?mtime=1755150732"
      id="icwp-wpsf-notbot-js"
    ></script>
    <script
      src="synspace.com/wp/wp-includes/js/jquery/jquery.min.js"
      id="jquery-core-js"
    ></script>
    <script
      src="synspace.com/wp/wp-includes/js/jquery/jquery-migrate.min.js"
      id="jquery-migrate-js"
    ></script>
    <script
      src="synspace.com/app/plugins/pg-responsive-images/src/js/pg-responsive-images.js"
      id="pg-responsive-images-script-js"
    ></script>
    <script
      src="synspace.com/app/plugins/pg-responsive-images/src/vendor/lazysizes/lazysizes.min.js"
      id="lazysizes-js"
    ></script>
    <script type="speculationrules">
      {
        "prefetch": [
          {
            "source": "document",
            "where": {
              "and": [
                { "href_matches": "\/*" },
                {
                  "not": {
                    "href_matches": [
                      "\/wp\/wp-*.php",
                      "\/wp\/wp-admin\/*",
                      "\/app\/uploads\/*",
                      "\/app\/*",
                      "\/app\/plugins\/*",
                      "\/app\/themes\/synspace\/*",
                      "\/*\\?(.+)"
                    ]
                  }
                },
                { "not": { "selector_matches": "a[rel~=\"nofollow\"]" } },
                {
                  "not": { "selector_matches": ".no-prefetch, .no-prefetch a" }
                }
              ]
            },
            "eagerness": "conservative"
          }
        ]
      }
    </script>
    <script
      type="module"
      src="synspace.com/app/plugins/borlabs-cookie/assets/javascript/borlabs-cookie.min42ab.js?ver=3.3.18.1"
      id="borlabs-cookie-core-js-module"
      data-cfasync="false"
      data-no-minify="1"
      data-no-optimize="1"
    ></script>
    <div
      data-nosnippet
      data-borlabs-cookie-consent-required="true"
      id="BorlabsCookieBox"
    ></div>
    <div id="BorlabsCookieWidget" class="brlbs-cmpnt-container"></div>
    <template id="brlbs-cmpnt-cb-template-facebook-content-blocker"
      ><div
        class="brlbs-cmpnt-container brlbs-cmpnt-content-blocker brlbs-cmpnt-with-individual-styles"
        data-borlabs-cookie-content-blocker-id="facebook-content-blocker"
        data-borlabs-cookie-content=""
      >
        <div class="brlbs-cmpnt-cb-preset-b brlbs-cmpnt-cb-facebook">
          <div
            class="brlbs-cmpnt-cb-thumbnail"
            style="
              background-image: url('synspace.com/app/uploads/borlabs-cookie/1/cb-facebook-main.png');
            "
          ></div>
          <div class="brlbs-cmpnt-cb-main">
            <div class="brlbs-cmpnt-cb-content">
              <p class="brlbs-cmpnt-cb-description">
                You are currently viewing a placeholder content from
                <strong>Facebook</strong>. To access the actual content, click
                the button below. Please note that doing so will share data with
                third-party providers.
              </p>
              <a
                class="brlbs-cmpnt-cb-provider-toggle"
                href="#"
                data-borlabs-cookie-show-provider-information
                role="button"
                >More Information</a
              >
            </div>
            <div class="brlbs-cmpnt-cb-buttons">
              <a
                class="brlbs-cmpnt-cb-btn"
                href="#"
                data-borlabs-cookie-unblock
                role="button"
                >Unblock content</a
              >
              <a
                class="brlbs-cmpnt-cb-btn"
                href="#"
                data-borlabs-cookie-accept-service
                role="button"
                style="display: none"
                >Accept required service and unblock content</a
              >
            </div>
          </div>
        </div>
      </div>
    </template>
    <script>
      (function () {
        const template = document.querySelector(
          "#brlbs-cmpnt-cb-template-facebook-content-blocker"
        );
        const divsToInsertBlocker = document.querySelectorAll(
          'div.fb-video[data-href*="//www.facebook.com/"], div.fb-post[data-href*="//www.facebook.com/"]'
        );
        for (const div of divsToInsertBlocker) {
          const blocked = template.content
            .cloneNode(true)
            .querySelector(".brlbs-cmpnt-container");
          blocked.dataset.borlabsCookieContent = btoa(
            unescape(encodeURIComponent(div.outerHTML))
          );
          div.replaceWith(blocked);
        }
      })();
    </script>
    <template id="brlbs-cmpnt-cb-template-gravity-forms-recaptcha"
      ><div
        class="brlbs-cmpnt-container brlbs-cmpnt-content-blocker brlbs-cmpnt-with-individual-styles"
        data-borlabs-cookie-content-blocker-id="gravity-forms-recaptcha"
        data-borlabs-cookie-content=""
      >
        <div
          class="brlbs-cmpnt-cb-preset-b brlbs-cmpnt-cb-recaptcha-gravity-forms"
        >
          <div
            class="brlbs-cmpnt-cb-thumbnail"
            style="
              background-image: url('synspace.com/app/uploads/borlabs-cookie/1/bct-google-recaptcha-main.png');
            "
          ></div>
          <div class="brlbs-cmpnt-cb-main">
            <div class="brlbs-cmpnt-cb-content">
              <p class="brlbs-cmpnt-cb-description">
                You need to load content from <strong>reCAPTCHA</strong> to
                submit the form. Please note that doing so will share data with
                third-party providers.
              </p>
              <a
                class="brlbs-cmpnt-cb-provider-toggle"
                href="#"
                data-borlabs-cookie-show-provider-information
                role="button"
                >More Information</a
              >
            </div>
            <div class="brlbs-cmpnt-cb-buttons">
              <a
                class="brlbs-cmpnt-cb-btn"
                href="#"
                data-borlabs-cookie-unblock
                role="button"
                >Unblock content</a
              >
              <a
                class="brlbs-cmpnt-cb-btn"
                href="#"
                data-borlabs-cookie-accept-service
                role="button"
                style="display: none"
                >Accept required service and unblock content</a
              >
            </div>
          </div>
        </div>
      </div>
    </template>
    <script>
      (function () {
        const template = document.querySelector(
          "#brlbs-cmpnt-cb-template-gravity-forms-recaptcha"
        );
        const divsToInsertBlocker = document.querySelectorAll(
          "div.ginput_container.ginput_recaptcha"
        );
        for (const div of divsToInsertBlocker) {
          const cb = template.content
            .cloneNode(true)
            .querySelector(".brlbs-cmpnt-container");
          div.appendChild(cb);
        }
      })();
    </script>
    <template id="brlbs-cmpnt-cb-template-instagram"
      ><div
        class="brlbs-cmpnt-container brlbs-cmpnt-content-blocker brlbs-cmpnt-with-individual-styles"
        data-borlabs-cookie-content-blocker-id="instagram"
        data-borlabs-cookie-content=""
      >
        <div class="brlbs-cmpnt-cb-preset-b brlbs-cmpnt-cb-instagram">
          <div
            class="brlbs-cmpnt-cb-thumbnail"
            style="
              background-image: url('synspace.com/app/uploads/borlabs-cookie/1/cb-instagram-main.png');
            "
          ></div>
          <div class="brlbs-cmpnt-cb-main">
            <div class="brlbs-cmpnt-cb-content">
              <p class="brlbs-cmpnt-cb-description">
                You are currently viewing a placeholder content from
                <strong>Instagram</strong>. To access the actual content, click
                the button below. Please note that doing so will share data with
                third-party providers.
              </p>
              <a
                class="brlbs-cmpnt-cb-provider-toggle"
                href="#"
                data-borlabs-cookie-show-provider-information
                role="button"
                >More Information</a
              >
            </div>
            <div class="brlbs-cmpnt-cb-buttons">
              <a
                class="brlbs-cmpnt-cb-btn"
                href="#"
                data-borlabs-cookie-unblock
                role="button"
                >Unblock content</a
              >
              <a
                class="brlbs-cmpnt-cb-btn"
                href="#"
                data-borlabs-cookie-accept-service
                role="button"
                style="display: none"
                >Accept required service and unblock content</a
              >
            </div>
          </div>
        </div>
      </div>
    </template>
    <script>
      (function () {
        const template = document.querySelector(
          "#brlbs-cmpnt-cb-template-instagram"
        );
        const divsToInsertBlocker = document.querySelectorAll(
          'blockquote.instagram-media[data-instgrm-permalink*="instagram.com/"],blockquote.instagram-media[data-instgrm-version]'
        );
        for (const div of divsToInsertBlocker) {
          const blocked = template.content
            .cloneNode(true)
            .querySelector(".brlbs-cmpnt-container");
          blocked.dataset.borlabsCookieContent = btoa(
            unescape(encodeURIComponent(div.outerHTML))
          );
          div.replaceWith(blocked);
        }
      })();
    </script>
    <template id="brlbs-cmpnt-cb-template-x-alias-twitter-content-blocker"
      ><div
        class="brlbs-cmpnt-container brlbs-cmpnt-content-blocker brlbs-cmpnt-with-individual-styles"
        data-borlabs-cookie-content-blocker-id="x-alias-twitter-content-blocker"
        data-borlabs-cookie-content=""
      >
        <div class="brlbs-cmpnt-cb-preset-b brlbs-cmpnt-cb-x">
          <div
            class="brlbs-cmpnt-cb-thumbnail"
            style="
              background-image: url('synspace.com/app/uploads/borlabs-cookie/1/cb-twitter-main.png');
            "
          ></div>
          <div class="brlbs-cmpnt-cb-main">
            <div class="brlbs-cmpnt-cb-content">
              <p class="brlbs-cmpnt-cb-description">
                You are currently viewing a placeholder content from
                <strong>X</strong>. To access the actual content, click the
                button below. Please note that doing so will share data with
                third-party providers.
              </p>
              <a
                class="brlbs-cmpnt-cb-provider-toggle"
                href="#"
                data-borlabs-cookie-show-provider-information
                role="button"
                >More Information</a
              >
            </div>
            <div class="brlbs-cmpnt-cb-buttons">
              <a
                class="brlbs-cmpnt-cb-btn"
                href="#"
                data-borlabs-cookie-unblock
                role="button"
                >Unblock content</a
              >
              <a
                class="brlbs-cmpnt-cb-btn"
                href="#"
                data-borlabs-cookie-accept-service
                role="button"
                style="display: none"
                >Accept required service and unblock content</a
              >
            </div>
          </div>
        </div>
      </div>
    </template>
    <script>
      (function () {
        const template = document.querySelector(
          "#brlbs-cmpnt-cb-template-x-alias-twitter-content-blocker"
        );
        const divsToInsertBlocker = document.querySelectorAll(
          "blockquote.twitter-tweet,blockquote.twitter-video"
        );
        for (const div of divsToInsertBlocker) {
          const blocked = template.content
            .cloneNode(true)
            .querySelector(".brlbs-cmpnt-container");
          blocked.dataset.borlabsCookieContent = btoa(
            unescape(encodeURIComponent(div.outerHTML))
          );
          div.replaceWith(blocked);
        }
      })();
    </script>
