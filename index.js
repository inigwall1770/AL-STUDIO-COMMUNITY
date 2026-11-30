// ============================================
// AL STUDIO BOT — PLUGIN LOADER
// ============================================

import fs from 'fs'
import path from 'path'
import chalk from 'chalk'
import { fileURLToPath } from 'url'

const __dirname = path.dirname(fileURLToPath(import.meta.url))

export async function loadPlugins() {
  const plugins = new Map()
  const files = fs.readdirSync(__dirname).filter(f => f.endsWith('.js') && f !== 'index.js')

  for (const file of files) {
    try {
      const mod = await import(`./${file}`)
      if (mod.default && Array.isArray(mod.default)) {
        for (const plugin of mod.default) {
          if (plugin.command) {
            const cmds = Array.isArray(plugin.command) ? plugin.command : [plugin.command]
            for (const cmd of cmds) plugins.set(cmd, plugin)
          }
        }
        console.log(chalk.green(`[PLUGIN] Loaded: ${file} (${mod.default.length} commands)`))
      }
    } catch (e) {
      console.log(chalk.red(`[PLUGIN ERROR] ${file}: ${e.message}`))
    }
  }

  console.log(chalk.cyan(`[PLUGIN] Total: ${plugins.size} commands\n`))
  return plugins
}
