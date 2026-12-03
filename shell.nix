{
    php-version ? 8.4,
    with-pcov ? false,
    with-xdebug ? false,
    with-blackfire ? false
}:

assert (!(php-version == 8.6 && with-pcov)) || builtins.throw "pcov is marked broken in nixpkgs for PHP 8.6, use --arg php-version 8.5 for coverage.";
assert (!(php-version == 8.6 && with-xdebug)) || builtins.throw "xdebug is marked broken in nixpkgs for PHP 8.6, use --arg php-version 8.5 for debugging.";

let
    nixpkgs = fetchTarball {
        url = "https://github.com/NixOS/nixpkgs/archive/619c39f6eac5d1ed6b8f073a9414baf7034b2356.tar.gz";
        sha256 = "1m4bsj927vplp8rd4fgb789cf897frgvcnp8q8w51bsycvjqzbd1";
    };

    pkgs = import nixpkgs {
        config = {
            allowUnfree = true;
        };
        overlays = [
            (final: prev:
                if prev.stdenv.hostPlatform.system == "aarch64-darwin" then {
                    blackfire = prev.blackfire.overrideAttrs (old: {
                        version = "2026.10.2";
                        src = prev.fetchurl {
                            url = "https://packages.blackfire.io/blackfire/2026.10.2/blackfire-darwin_arm64.pkg.tar.gz";
                            sha256 = "sha256-8XYmYKnE5AFf9l698kSEDhYTfFGyRoXVoaFBRl9BFgk=";
                        };
                    });
                } else {}
            )
        ];
    };

    base-php = if php-version == 8.3 then
        pkgs.php83
    else if php-version == 8.4 then
        pkgs.php84
    else if php-version == 8.5 then
        pkgs.php85
    else if php-version == 8.6 then
        pkgs.php86
    else
        throw "Unsupported php version, use 8.3, 8.4, 8.5 or 8.6";

    php = pkgs.callPackage ./.nix/pkgs/php/package.nix {
        php = base-php;
        inherit with-pcov with-xdebug with-blackfire;
    };

    fnox = pkgs.callPackage ./.nix/pkgs/fnox/package.nix { };
    fnox-wrappers = pkgs.callPackage ./.nix/fnox/wrappers.nix { inherit fnox; composer = php.packages.composer; };
in
pkgs.mkShell {
    buildInputs = [
        php
        fnox-wrappers.composer
        fnox
        fnox-wrappers.gh
        pkgs.starship
        pkgs.figlet
        pkgs.act
        pkgs.actionlint
        pkgs.zizmor
    ]
        ++ pkgs.lib.optional with-blackfire fnox-wrappers.blackfire
    ;

    shellHook = ''
    if [ -f "$PWD/.nix/shell/starship.toml" ]; then
        export STARSHIP_CONFIG="$PWD/.nix/shell/starship.toml"
    else
        export STARSHIP_CONFIG="$PWD/.nix/shell/starship.toml.dist"
    fi

    if [ -f "$PWD/.nix/blackfire/blackfire.env" ]; then
        set -a; . "$PWD/.nix/blackfire/blackfire.env"; set +a
    fi

    eval "$(${pkgs.starship}/bin/starship init bash)"

    clear
    figlet "Static Content Generator"
    '';
}
