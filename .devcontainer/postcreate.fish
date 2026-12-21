#!/usr/bin/env fish

## Git
# git config core.hooksPath .githooks
# chmod +x .githooks/*

# echo "Git Hooks path set to ./.githooks"


## Fisher
curl -sL https://raw.githubusercontent.com/jorgebucaran/fisher/main/functions/fisher.fish | source
fisher install jorgebucaran/fisher


## Hydro: Catppuccin Mocha
fisher install catppuccin/fish
fish_config theme choose "catppuccin-mocha"

echo "Installed catppuccin-mocha theme"

if not functions -q hydro
   fisher install jorgebucaran/hydro
end

# Symbols
set --universal hydro_symbol_prompt "❯"
set --universal hydro_symbol_git_dirty "*"
set --universal hydro_symbol_git_ahead "↑"
set --universal hydro_symbol_git_behind "↓"

# Colors
set --universal hydro_color_pwd "#89b4fa"
set --universal hydro_color_git "#a6e3a1"
set --universal hydro_color_prompt "#cba6f7"
set --universal hydro_color_error "#f38ba8"
set --universal hydro_color_duration "#6c7086"
set --universal hydro_color_start "#cba6f7"

# Layout
set --universal hydro_multiline false

# Directory
set --universal fish_prompt_pwd_dir_length 1

# Command duration (milliseconds)
set --universal hydro_cmd_duration_threshold 500

echo "Hydro configured successfully!"

exit 0
