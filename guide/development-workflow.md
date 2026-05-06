# Development Workflow Guide: Moiz Affiliate Pro

This guide documents the implementation of code quality tools, validation workflows, and the production release process for the Moiz Affiliate Pro plugin.

## 1. Code Quality & Standards

To maintain high-quality code and adhere to WordPress Coding Standards (WPCS), we implemented automated linting and formatting.

### PHP Standards (PHPCS)
We use **PHP_CodeSniffer** with WordPress-specific rules.
- **Config file**: `phpcs.xml.dist`
- **Check code**: `npm run lint:php` (Runs `./vendor/bin/phpcs`)
- **Auto-fix code**: `composer run fix` (Runs `./vendor/bin/phpcbf`)

### JS/CSS Standards (@wordpress/scripts)
We use the official WordPress development toolset.
- **Lint JS**: `npm run lint:js`
- **Lint CSS**: `npm run lint:css`
- **Auto-format**: `npm run format`

---

## 2. Automated Validation (Git Hooks)

To prevent sub-standard code from entering the repository, we implemented a pre-commit validation layer using **Husky** and **lint-staged**.

### How it works:
When you run `git commit`, the following happens automatically:
1. **For PHP files**: The script runs PHPCS to check for errors.
2. **For JS/CSS files**: The script runs ESLint/Prettier to format and validate the code.
3. **If errors are found**: The commit is blocked until you fix them.

### Setup Commands:
- `npm run prepare`: Ensures Husky is installed and active in your local `.git` folder.

---

## 3. Production Release Process

Creating a production-ready zip file requires more than just zipping the root folder. It requires building assets and excluding development files.

### The Release Script
We implemented a custom PowerShell script: `bin/release.ps1`.

**What it does:**
1. **Builds Assets**: Runs `npm run build` to compile React code into the `build/` folder.
2. **Cleans Dependencies**: Runs `composer install --no-dev` to remove heavy development tools (like PHPCS) from the production bundle.
3. **Packages Plugin**: Copies only the core files into a temporary folder and zips it.
4. **WP Standard**: The zip structure follows WordPress requirements (all files inside a `moiz-affiliate-pro/` folder).
5. **Restores Workspace**: Re-installs dev dependencies so you can continue coding.

### Command:
```powershell
npm run release
```
The output will be saved as `release/moiz-affiliate-pro.zip`.

---

## 4. Summary of Commands

| Task | Command |
| :--- | :--- |
| **Start Development** | `npm run start` |
| **Build for Production** | `npm run build` |
| **Check PHP Syntax** | `npm run lint:php` |
| **Fix PHP Errors** | `composer run fix` |
| **Check JS/CSS** | `npm run lint:js` / `npm run lint:css` |
| **Create Release Zip** | `npm run release` |

---

## 5. Troubleshooting
- **Composer/PHP Errors**: If the release script fails to find PHP or Composer, check the environment paths at the top of `bin/release.ps1`.
- **Linting Failures**: If a commit is blocked, run `npm run format` and `composer run fix` to resolve most issues automatically.

---

## 6. Testing Manual (Network Integrations)

The plugin includes a robust mockup system to test FMTC, AWIN, and CJ integrations without requiring live API keys.

### Testing with Mock Data
To see the plugin in action with sample data:
1. **Navigate to Settings**: Go to `Affiliate Pro > Settings` in the WordPress dashboard.
2. **Leave API Keys Empty**: Ensure the API key fields for FMTC, AWIN, and CJ are empty.
3. **Trigger Fetch**: The plugin is programmed to automatically fall back to internal mock data when no keys are provided.
4. **View Output**:
   - Check the **Affiliate Dashboard** in the admin area to see the compiled deals.
   - Use the **WooCommerce Bridge** to see how these deals map to your products.

### Mock Data Summary:
| Network | Behavior with Empty Key | Sample Data Included |
| :--- | :--- | :--- |
| **FMTC** | Returns 2 sample deals | Summer Sale (20% Off), BOGO Offer |
| **AWIN** | Returns 1 sample deal | electronics Cashback (15%) |
| **CJ** | Returns 1 sample deal | $50 Signup Credit |

### Switching to Live Data
Once testing is complete:
1. Enter your production API keys in the settings page.
2. The plugin will detect the keys and automatically switch from `get_mock_deals()` to the live `fetch_deals()` API logic.
