# PHP Encoder & Obfuscator Detector

[![Supported Formats](https://img.shields.io/badge/formats-20%2B-ff2e93)](https://decodesrc.com/p/supported-php-decoders?utm_source=github&utm_medium=badge&utm_campaign=encoder-detector)
[![Free Online Tools](https://img.shields.io/badge/free%20tools-PHP%20%26%20Bash-10b981)](https://decodesrc.com/tools/php-deobfuscator?utm_source=github&utm_medium=badge&utm_campaign=encoder-detector)
[![REST API v1](https://img.shields.io/badge/REST%20API-v1-6366f1)](https://decodesrc.com/api?utm_source=github&utm_medium=badge&utm_campaign=encoder-detector)
[![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

Fast, zero-dependency CLI & GitHub Action for **PHP 8 migration audits** and **legacy codebase discovery**. Recursively scans any PHP project (WHMCS, WordPress, OpenCart, Bitrix, PrestaShop, Laravel, Magento) and reports every encoded or obfuscated file by reading file headers only — **never executes code**.

> **Read-only static scanner:** This repository contains header detection signatures only (no decryption or decompilation code). For authorized source recovery, batch decoding (up to 5,000 files), PHP 8.4 migration, and full IOC/license reports, see **[DecodeSRC.com](https://decodesrc.com/?utm_source=github&utm_medium=readme&utm_campaign=encoder-detector)**.

---

## Quick Start

### Python 3 (zero dependencies)
```bash
python3 php_encoder_detector.py ./path/to/php-project
python3 php_encoder_detector.py ./path/to/php-project --md > audit.md
python3 php_encoder_detector.py ./path/to/php-project --json
```

### PHP 7.4 / 8.x (zero dependencies)
```bash
php php_encoder_detector.php ./path/to/php-project
```

### Example Output
```text
Scanned 1,420 PHP files in ./whmcs-addon (47 encoded/obfuscated):

  Encoder / Technique     Count
  ──────────────────────  ─────
  ionCube                    42
  SourceGuardian              3
  eval / base64 wrapper       2

Files:
  [ionCube]         hooks.php
  [ionCube]         lib/LicenseClient.php
  [SourceGuardian]  modules/gateway/callback.php
  [eval/base64]     includes/legacy_helper.php

────────────────────────────────────────────────────────────
Need clean source, IOC/license audit, or PHP 8.4 migration?
→ Free preview & batch decode: https://decodesrc.com/?utm_source=github&utm_medium=cli&utm_campaign=encoder-detector
→ Free snippet deobfuscator (≤5 KB): https://decodesrc.com/tools/php-deobfuscator
→ Delivery standard & sample report: https://decodesrc.com/p/decoding-standard
```

---

## Use in GitHub Actions (CI/CD Audit)

Detect encoded third-party plugins or obfuscated files in pull requests automatically:

```yaml
name: PHP Legacy & Encoded File Audit
on: [pull_request]
jobs:
  scan:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4
      - uses: decodesrc/php-encoder-detector@v1
        with:
          path: "."
```

---

## Detected Encoders & Obfuscators

- **Bytecode / Commercial Encoders:** ionCube, SourceGuardian, Zend Guard, Swoole Compiler, Nu-Coder (NuSphere), Mofang / mfenc, PHPBolt, phpShield, TrueBug, ScrewPlus, php_screw, ScrewIm, php-beast, Turck MMCache / eAccelerator, PHP Defender, CodeLock, SourceCop, ByteRun.
- **Obfuscators & Wrappers:** PHP LockIt!, multi-layer `eval(base64_decode(...))` / `gzinflate` / `str_rot13`, `goto` obfuscation, hex-variable (`${"\x47..."}`) wrappers.

---

## Local Scanner vs DecodeSRC.com Cloud

| Capability | Local CLI (this repo) | [DecodeSRC.com](https://decodesrc.com/?utm_source=github&utm_medium=table&utm_campaign=encoder-detector) |
|---|---|---|
| Header detection (20+ encoders) | ✅ Free | ✅ Free |
| Free preview before paying | — | ✅ Free |
| Automated source recovery (single / ZIP / PHAR up to 5,000 files) | — | ✅ Automated |
| Free online PHP snippet deobfuscator (≤ 5 KB) & Bash/PowerShell tool | — | ✅ Free |
| Project-wide IOC, license & PHP 8.2–8.4 migration audit (`decodesrc-report.md`) | — | ✅ Included |
| REST API v1 & Telegram Bot | — | ✅ Available |

---

## Related Resources

- **Official REST API v1 Clients:** [decodesrc-api-examples](https://decodesrc.com/api?utm_source=github&utm_medium=readme&utm_campaign=encoder-detector)
- **Free Online Encoder Detector:** https://decodesrc.com/tools/ioncube-version-detector
- **Free Online PHP Deobfuscator (≤ 5 KB):** https://decodesrc.com/tools/php-deobfuscator
- **Free Online Bash & PowerShell Deobfuscator:** https://decodesrc.com/tools/bash-deobfuscator
- **Telegram Bot Guide:** https://decodesrc.com/p/telegram-bot-guide
