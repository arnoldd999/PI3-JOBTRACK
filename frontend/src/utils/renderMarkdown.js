import MarkdownIt from 'markdown-it'
import DOMPurify from 'dompurify'

const md = new MarkdownIt({
  html: false,
  breaks: true,
  linkify: true,
})

const defaultLinkOpen =
  md.renderer.rules.link_open ||
  ((tokens, idx, options, env, self) => self.renderToken(tokens, idx, options))

md.renderer.rules.link_open = (tokens, idx, options, env, self) => {
  const token = tokens[idx]
  if (token.attrIndex('target') < 0) token.attrPush(['target', '_blank'])
  if (token.attrIndex('rel') < 0) token.attrPush(['rel', 'noopener noreferrer'])
  return defaultLinkOpen(tokens, idx, options, env, self)
}

/** Convierte Markdown a HTML sanitizado para v-html. */
export function renderMarkdown(text) {
  const source = String(text || '').trim()
  if (!source) return ''
  return DOMPurify.sanitize(md.render(source), {
    ADD_ATTR: ['target', 'rel'],
  })
}
