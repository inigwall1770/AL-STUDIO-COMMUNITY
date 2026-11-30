// ============================================
// AL STUDIO BOT v1.0.0
// WhatsApp Bot by AL STUDIO
// Build · Code · Create
// ============================================

import makeWASocket, {
  useMultiFileAuthState,
  DisconnectReason,
  fetchLatestBaileysVersion,
  makeCacheableSignalKeyStore,
  jidNormalizedUser,
  getContentType,
  downloadContentFromMessage,
} from '@whiskeysockets/baileys'
import pino from 'pino'
import { Boom } from '@hapi/boom'
import fs from 'fs'
import path from 'path'
import chalk from 'chalk'
import figlet from 'figlet'
import { CONFIG, isOwner } from './config.js'
import { handleMessage } from './handler.js'
import { loadPlugins } from './plugins/index.js'
import readline from 'readline'

// ── STATE GLOBAL ──────────────────────────────
export let botSocket = null
export const sewaDB   = JSON.parse(fs.existsSync('./db/sewa.json')   ? fs.readFileSync('./db/sewa.json')   : '{}')
export const groupDB  = JSON.parse(fs.existsSync('./db/group.json')  ? fs.readFileSync('./db/group.json')  : '{}')
export const memberDB = JSON.parse(fs.existsSync('./db/member.json') ? fs.readFileSync('./db/member.json') : '{}')

// ── SAVE DB ───────────────────────────────────
export function saveDB(name, data) {
  if (!fs.existsSync('./db')) fs.mkdirSync('./db')
  fs.writeFileSync(`./db/${name}.json`, JSON.stringify(data, null, 2))
}

// ── BANNER ────────────────────────────────────
function printBanner() {
  console.clear()
  console.log(chalk.cyan(figlet.textSync('AL STUDIO', { font: 'Big' })))
  console.log(chalk.blue('  ══════════════════════════════════════'))
  console.log(chalk.white(`  ${CONFIG.BOT_NAME} v${CONFIG.BOT_VERSION}`))
  console.log(chalk.yellow(`  Owner: ${CONFIG.OWNER_NAME}`))
  console.log(chalk.green('  Build · Code · Create'))
  console.log(chalk.blue('  ══════════════════════════════════════\n'))
}

// ── INPUT HELPER ──────────────────────────────
function question(prompt) {
  const rl = readline.createInterface({ input: process.stdin, output: process.stdout })
  return new Promise(resolve => rl.question(prompt, ans => { rl.close(); resolve(ans.trim()) }))
}

// ── CONNECT ───────────────────────────────────
async function connectBot() {
  printBanner()

  if (!fs.existsSync('./db')) fs.mkdirSync('./db')
  if (!fs.existsSync('./sessions')) fs.mkdirSync('./sessions')

  const { state, saveCreds } = await useMultiFileAuthState('./sessions')
  const { version } = await fetchLatestBaileysVersion()
  const plugins = await loadPlugins()

  console.log(chalk.yellow(`[AL STUDIO] Baileys v${version.join('.')} loaded`))

  const sock = makeWASocket({
    version,
    logger: pino({ level: 'silent' }),
    printQRInTerminal: false,  // Pakai pairing code
    auth: {
      creds: state.creds,
      keys: makeCacheableSignalKeyStore(state.keys, pino({ level: 'silent' })),
    },
    browser: ['AL STUDIO BOT', 'Chrome', '126.0.0'],
    markOnlineOnConnect: true,
    generateHighQualityLinkPreview: true,
    syncFullHistory: false,
  })

  botSocket = sock

  // ── PAIRING CODE (jika belum login) ──────────
  if (!sock.authState.creds.registered) {
    console.log(chalk.cyan('\n[PAIRING] Masukkan nomor WA bot (format: 628xxx):'))
    const nomor = await question(chalk.white('  Nomor → '))
    const sanitized = nomor.replace(/[^0-9]/g, '')
    if (!sanitized) { console.log(chalk.red('[ERROR] Nomor tidak valid!')); process.exit(1) }

    setTimeout(async () => {
      try {
        const code = await sock.requestPairingCode(sanitized)
        const formatted = code.match(/.{1,4}/g)?.join('-') || code
        console.log(chalk.green('\n╔══════════════════════════════╗'))
        console.log(chalk.green('║                              ║'))
        console.log(chalk.white(`║   KODE PAIRING: `) + chalk.yellow.bold(formatted) + chalk.white('   ║'))
        console.log(chalk.green('║                              ║'))
        console.log(chalk.green('╚══════════════════════════════╝'))
        console.log(chalk.cyan('\n  Langkah:'))
        console.log(chalk.white('  1. Buka WhatsApp di HP'))
        console.log(chalk.white('  2. Perangkat Tertaut → Tautkan Perangkat'))
        console.log(chalk.white('  3. Pilih "Tautkan dengan nomor telepon"'))
        console.log(chalk.yellow(`  4. Masukkan kode: ${formatted}\n`))
      } catch (e) {
        console.log(chalk.red('[PAIRING ERROR]', e.message))
      }
    }, 3000)
  }

  // ── EVENT: CREDS UPDATE ──────────────────────
  sock.ev.on('creds.update', saveCreds)

  // ── EVENT: CONNECTION ────────────────────────
  sock.ev.on('connection.update', ({ connection, lastDisconnect, qr }) => {
    if (connection === 'close') {
      const reason = new Boom(lastDisconnect?.error)?.output?.statusCode
      console.log(chalk.red(`[DISCONNECT] Reason: ${reason}`))
      if (reason !== DisconnectReason.loggedOut) {
        console.log(chalk.yellow('[RECONNECT] Mencoba reconnect...'))
        setTimeout(connectBot, 3000)
      } else {
        console.log(chalk.red('[LOGGED OUT] Hapus folder sessions/ lalu restart.'))
        process.exit(0)
      }
    }
    if (connection === 'open') {
      console.log(chalk.green(`\n[ONLINE] ${CONFIG.BOT_NAME} berhasil terhubung!`))
      console.log(chalk.cyan(`[JID] ${sock.user?.id}`))
      // Kirim notif ke owner
      for (const ownerNum of CONFIG.OWNER_NUMBER) {
        sock.sendMessage(`${ownerNum}@s.whatsapp.net`, {
          text: `✅ *${CONFIG.BOT_NAME}* berhasil online!\n⏰ ${new Date().toLocaleString('id-ID', { timeZone: CONFIG.TIMEZONE })}`
        }).catch(() => {})
      }
    }
  })

  // ── EVENT: MESSAGES ──────────────────────────
  sock.ev.on('messages.upsert', async ({ messages, type }) => {
    if (type !== 'notify') return
    for (const msg of messages) {
      if (!msg.message) continue
      if (msg.key.fromMe && !isOwner(msg.key.remoteJid)) continue
      try {
        await handleMessage(sock, msg, { plugins, sewaDB, groupDB, memberDB })
      } catch (e) {
        console.log(chalk.red('[MSG ERROR]', e.message))
      }
    }
  })

  // ── EVENT: GROUP PARTICIPANTS ─────────────────
  sock.ev.on('group-participants.update', async ({ id, participants, action }) => {
    const gcfg = groupDB[id] || {}
    for (const jid of participants) {
      const nomor = jid.replace('@s.whatsapp.net', '')
      try {
        const meta = await sock.groupMetadata(id).catch(() => null)
        const nama = meta?.participants?.find(p => p.id === jid)?.name || nomor
        const grup = meta?.subject || id

        if (action === 'add' && gcfg.welcome !== false && CONFIG.FITUR.WELCOME) {
          const teks = (gcfg.welcomeText || CONFIG.WELCOME_TEXT)
            .replace('{nama}', `@${nomor}`)
            .replace('{grup}', grup)
          await sock.sendMessage(id, { text: teks, mentions: [jid] })
        }

        if (action === 'remove' && gcfg.goodbye !== false && CONFIG.FITUR.GOODBYE) {
          const teks = (gcfg.goodbyeText || CONFIG.GOODBYE_TEXT)
            .replace('{nama}', nomor)
            .replace('{grup}', grup)
          await sock.sendMessage(id, { text: teks })
        }
      } catch (e) {}
    }
  })

  // ── EVENT: ANTI-CALL ─────────────────────────
  sock.ev.on('call', async (calls) => {
    for (const call of calls) {
      if (call.status === 'offer' && CONFIG.FITUR.ANTI_CALL) {
        await sock.rejectCall(call.id, call.from)
        await sock.sendMessage(call.from, { text: '🚫 *Maaf, bot tidak menerima panggilan.*' })
      }
    }
  })

  return sock
}

connectBot().catch(console.error)
