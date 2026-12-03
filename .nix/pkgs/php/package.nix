{
    php,
    with-pcov ? false,
    with-xdebug ? false,
    with-blackfire ? false
}:

let
    localOrDist = name: if builtins.pathExists (./../../php/lib + "/${name}")
        then builtins.readFile (./../../php/lib + "/${name}")
        else builtins.readFile (./../../php/lib + "/${name}.dist");

    projectPHP = php.withExtensions (
    { all, ... }:
    with all;
        [
            bcmath
            ctype
            curl
            dom
            fileinfo
            filter
            iconv
            intl
            mbstring
            openssl
            pcntl
            posix
            session
            simplexml
            sodium
            tokenizer
            xmlreader
            xmlwriter
            zip
            zlib
        ]
        ++ (if all ? opcache then [opcache] else [])
        ++ (if with-xdebug then [xdebug] else [])
        ++ (if with-pcov then [pcov] else [])
        ++ (if with-blackfire then [blackfire] else [])
    );
in
projectPHP.buildEnv {
    extraConfig = localOrDist "php.ini"
        + "\n" + (if with-xdebug then localOrDist "xdebug.ini" else "")
        + "\n" + (if with-pcov then localOrDist "pcov.ini" else "")
        + "\n" + (if with-blackfire then localOrDist "blackfire.ini" else "");
}
