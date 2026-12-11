# Security policy

Please report a vulnerability privately through GitHub's "Report a vulnerability" (Security tab of this repository), not in a public issue. Include the SDK version, PHP version and a minimal reproduction.

Pass credentials through `Configuration` using your application's secret store or environment. The default OAuth2 provider caches tokens in memory.
