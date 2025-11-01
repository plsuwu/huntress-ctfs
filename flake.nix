{
  inputs = {
    nixpkgs.url = "github:nixos/nixpkgs/nixpkgs-unstable";
  };

  outputs =
    { self, nixpkgs }:
    let
      system = "x86_64-linux";
      # pkgs = nixpkgs.legacyPackages.${system};
      pkgs = import nixpkgs {
        inherit system;
        config.allowUnfree = true;
      };
      pyv = pkgs.python313;
      pypiPkgs = with pkgs.python313Packages; [
        pyexiftool
        exchangelib
        pycryptodome
        py7zr
      ];
    in
    {
      devShells.${system}.default = pkgs.mkShell {
        NIX_LD_LIBRARY_PATH = pkgs.lib.makeLibraryPath (
          with pkgs;
          [
            # stdenv.cc.cc
            openssl
            libgcc
            glibc
            zlib

            php
          ]
        );

        nativeBuildInputs = [
          pkgs.pkg-config
        ];

        buildInputs = with pkgs; [
          libxml2
          krb5

          pyv
          pypiPkgs

          exiftool
          nodejs

          azure-cli
          netcat-gnu

          # volatility2-bin
          # volatility3

          pkg-config
          uv
          bun

          flare-floss
          powershell

          gcc
          metasploit

          cmake
          openvpn

          chainsaw
        ];

        shellHook = ''
          # echo "${pkgs.openssl.dev}"
          export LD_LIBRARY_PATH=$LD_LIBRARY_PATH:$NIX_LD_LIBRARY_PATH
          export PKG_CONFIG_PATH=$PKG_CONFIG_PATH:${pkgs.openssl.dev}/lib/pkgconfig
        '';
      };
    };
}
