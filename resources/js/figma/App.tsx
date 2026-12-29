import { useEffect, useRef, useState } from 'react'
import type { PointerEvent as ReactPointerEvent, ReactNode } from 'react'
import { createBrowserRouter, Link, Navigate, NavLink, Outlet, RouterProvider, useLocation } from 'react-router'
import { bio, certifications, education, email, experience, location, name, projects, social, softSkills, technicalSkills, website } from './portfolio'
import type { Project, Skill } from './portfolio'

const nav: { label: string; to: string; icon: string; mobileLabel?: string; fullLabel?: string }[] = [
  { label: 'Home', to: '/', icon: 'home' },
  { label: 'Projects', to: '/projects', icon: 'grid' },
  { label: 'Experience', mobileLabel: 'Work', to: '/experiences', icon: 'briefcase' },
  { label: 'Education', mobileLabel: 'School', to: '/educations', icon: 'school' },
  { label: 'Skills', to: '/skills', icon: 'code' },
  { label: 'Certs', fullLabel: 'Certifications', to: '/certifications', icon: 'award' },
]
const wrap = 'mx-auto w-full max-w-[1360px] px-5 sm:px-9 xl:px-14'
const page = `${wrap} py-8 sm:py-12`
const glassSurface = 'border border-white/90 shadow-[0_18px_50px_-32px_#5d285575] backdrop-blur-xl'
const glass = `${glassSurface} bg-white/55`
const mono = 'font-mono text-xs font-medium uppercase tracking-[.15em]'
const glassTint = `${glassSurface} bg-petal/55`
const glassPress = 'transition-[transform,background-color,box-shadow] duration-200 motion-safe:[transform:perspective(420px)_translateZ(0px)] motion-safe:active:[transform:perspective(420px)_translateZ(-12px)]'
const glassButton = `${glass} ${glassPress} rounded-full text-action ring-1 ring-action/20 hover:bg-white/80 hover:ring-action/55`
const primary = `${glassTint} ${glassPress} inline-flex min-h-12 items-center justify-center gap-3 rounded-full px-5 text-sm font-extrabold text-action ring-1 ring-action/30 hover:bg-petal/80 hover:ring-action/55`
const secondary = `${glassButton} inline-flex min-h-12 items-center justify-center gap-3 px-4 text-sm font-bold`
const paths: Record<string, ReactNode> = {
  upRight: <path d="M6 18 18 6M8 6h10v10" />,
  right: <path d="M4 12h15m-6-6 6 6-6 6" />,
  down: <path d="M12 4v15m-6-6 6 6 6-6" />,
  home: <><path d="m3 10 9-7 9 7v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z" /><path d="M10 21v-7h4v7" /></>,
  briefcase: <><rect x="3" y="7" width="18" height="13" rx="2" /><path d="M8 7V4h8v3M3 13h18m-11 0v2h4v-2" /></>,
  school: <><path d="m2 9 10-5 10 5-10 5-10-5Zm4 2v6c3 3 9 3 12 0v-6m4-2v7" /></>,
  award: <><circle cx="12" cy="8" r="6" /><path d="m8.2 13.1-1.2 8L12 18.5l5 2.6-1.2-8" /></>,
  pin: <><path d="M20 10c0 5-8 10-8 10S4 15 4 10a8 8 0 1 1 16 0Z" /><circle cx="12" cy="10" r="2.5" /></>,
  mail: <><rect x="3" y="5" width="18" height="14" rx="2" /><path d="m4 7 8 6 8-6" /></>,
  code: <path d="m8 7-5 5 5 5m8-10 5 5-5 5m-3-14-2 18" />,
  grid: <><rect x="4" y="4" width="6" height="6" rx="1" /><rect x="14" y="4" width="6" height="6" rx="1" /><rect x="4" y="14" width="6" height="6" rx="1" /><rect x="14" y="14" width="6" height="6" rx="1" /></>,
  list: <path d="M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01" />,
  close: <path d="m6 6 12 12M18 6 6 18" />,
  menu: <path d="M4 7h16M4 12h16M4 17h16" />,
  phone: <path d="M7 3H5a2 2 0 0 0-2 2 16 16 0 0 0 16 16 2 2 0 0 0 2-2v-2l-5-2-1.5 2a13 13 0 0 1-7.5-7.5L9 8 7 3Z" />,
  globe: <><circle cx="12" cy="12" r="9" /><ellipse cx="12" cy="12" rx="4" ry="9" /><path d="M3 12h18" /></>,
}
function Icon({ id, size = 18 }: { id: string; size?: number }) {
  return <svg aria-hidden="true" width={size} height={size} className="shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.65" strokeLinecap="round" strokeLinejoin="round">{paths[id]}</svg>
}

function CoverArtwork() {
  const [failed, setFailed] = useState(false)
  if (failed) return null
  return <div aria-hidden="true" className="pointer-events-none absolute inset-0 -z-10 overflow-hidden">
    <div className="absolute -inset-[3%] motion-safe:animate-cover-drift">
      <img src="/images/pink-glass-cover.webp" alt="" width={1792} height={768} fetchPriority="high" onError={() => setFailed(true)} className="h-full w-full object-cover object-[82%_55%]" />
    </div>
    <div className="absolute inset-0 bg-rosewash/25" />
  </div>
}

function Photo({ file, alt, className = '', eager = false }: { file: string; alt: string; className?: string; eager?: boolean }) {
  const [failed, setFailed] = useState(false)
  const imagePath = file === 'kendra-profile.jpg'
    ? '/images/profile/kendra-profile.jpg'
    : `/images/projects/${file}`
  return failed
    ? <div className="grid h-full w-full place-items-center bg-blush p-4 text-center text-sm font-semibold text-berry">{alt} unavailable</div>
    : <img className={className} src={imagePath} alt={alt} loading={eager ? 'eager' : 'lazy'} onError={() => setFailed(true)} />
}

function PortraitStage() {
  const stageRef = useRef<HTMLDivElement>(null)
  useEffect(() => {
    const stage = stageRef.current
    if (!stage) return
    const canTilt = window.matchMedia('(any-hover: hover) and (any-pointer: fine) and (prefers-reduced-motion: no-preference)')
    let frame: number | undefined
    const reset = () => {
      if (frame !== undefined) window.cancelAnimationFrame(frame)
      frame = undefined
      stage.style.removeProperty('--tilt-x')
      stage.style.removeProperty('--tilt-y')
      stage.removeAttribute('data-tilting')
    }
    const move = (event: PointerEvent) => {
      if (!canTilt.matches || event.pointerType !== 'mouse') return
      if (frame !== undefined) window.cancelAnimationFrame(frame)
      frame = window.requestAnimationFrame(() => {
        frame = undefined
        const { left, top, width, height } = stage.getBoundingClientRect()
        if (!width || !height) return
        const x = Math.max(0, Math.min(1, (event.clientX - left) / width))
        const y = Math.max(0, Math.min(1, (event.clientY - top) / height))
        stage.style.setProperty('--tilt-x', `${(0.5 - y) * 12}deg`)
        stage.style.setProperty('--tilt-y', `${(x - 0.5) * 14}deg`)
        stage.style.setProperty('--light-x', `${x * 100}%`)
        stage.style.setProperty('--light-y', `${y * 100}%`)
        stage.setAttribute('data-tilting', '')
      })
    }
    stage.addEventListener('pointermove', move, { passive: true })
    stage.addEventListener('pointerleave', reset)
    stage.addEventListener('pointercancel', reset)
    canTilt.addEventListener('change', reset)
    return () => {
      reset()
      stage.removeEventListener('pointermove', move)
      stage.removeEventListener('pointerleave', reset)
      stage.removeEventListener('pointercancel', reset)
      canTilt.removeEventListener('change', reset)
    }
  }, [])

  return <div ref={stageRef} className="group relative min-h-[315px] perspective-[1100px] sm:min-h-[390px] lg:min-h-[clamp(390px,61dvh,520px)]">
    <figure className="pointer-events-none absolute inset-0 transform-3d motion-safe:[transform:rotateX(var(--tilt-x,0deg))_rotateY(var(--tilt-y,0deg))] motion-safe:transition-transform motion-safe:duration-300 motion-safe:ease-out">
      <div aria-hidden="true" className="absolute inset-0 rounded-t-[32%] rounded-b-[4px] border border-white bg-blush shadow-[0_18px_50px_-32px_#5d285575] motion-safe:[transform:translateZ(-18px)]" />
      <div className="absolute inset-0 isolate overflow-hidden rounded-t-[32%] rounded-b-[4px] border border-white bg-petal">
        <CoverArtwork />
        <div className="absolute inset-x-[9%] inset-y-0 flex items-end justify-center mix-blend-multiply motion-safe:animate-cover-portrait">
          <Photo file="kendra-profile.jpg" alt={`Portrait of ${name}`} eager className="h-[92%] w-full object-contain object-bottom" />
        </div>
        <div aria-hidden="true" className="absolute inset-0 bg-[radial-gradient(ellipse_at_var(--light-x,50%)_var(--light-y,50%),#ffffff48,transparent_58%)] opacity-0 transition-opacity duration-300 motion-safe:group-data-[tilting]:opacity-100" />
      </div>
      <div aria-hidden="true" className="absolute inset-x-[7%] inset-y-3 rounded-t-[32%] border border-white/85 motion-safe:[transform:translateZ(12px)]" />
      <figcaption className={`${glass} absolute inset-x-3 bottom-3 flex flex-wrap items-center justify-between gap-x-3 gap-y-1 rounded-md px-3 py-2.5 text-action sm:inset-x-4 sm:bottom-4 sm:px-4 motion-safe:[transform:translateZ(28px)]`}>
        <span className="text-sm font-extrabold">Computer Science Student</span>
        <span className="text-sm font-semibold">University of St. La Salle · 2027</span>
      </figcaption>
    </figure>
  </div>
}

function PageTitle({ title, description, aside }: { title: ReactNode; description?: string; aside?: ReactNode }) {
  return <div className="mb-7 flex flex-wrap items-end justify-between gap-x-10 gap-y-4 border-b border-control/55 pb-5 sm:mb-9 sm:pb-7">
    <h1 className="font-display text-[clamp(3rem,8.1vw,8rem)] leading-[.92] tracking-[-.05em] text-action">{title}</h1>
    {description && <p className="max-w-[35ch] text-[15px] leading-relaxed text-muted">{description}</p>}
    {aside}
  </div>
}

function Tags({ tags }: { tags: string[] }) {
  return <ul className="flex flex-wrap gap-1.5" aria-label="Project technologies and focus areas">{tags.map(tag => <li key={tag} className="rounded-full bg-blush px-2.5 py-1 text-xs font-bold text-berry">{tag}</li>)}</ul>
}

function ProjectBook({ project, index, active, onSelect }: { project: Project; index: number; active: boolean; onSelect: () => void }) {
  const palettes = [
    'from-[#f9d8e7] via-[#fff4f8] to-[#d9c6e9]',
    'from-[#e5ddf4] via-[#fff5f7] to-[#f1c9d9]',
    'from-[#f6dfcb] via-[#fff4ef] to-[#dfc9ed]',
    'from-[#d9e8e0] via-[#f3f8f1] to-[#f3d3e1]',
  ]
  return <button type="button" onClick={onSelect} aria-pressed={active} title={`Open ${project.title}`} className={`project-book ${active ? 'project-book-active' : ''}`}>
    <span className={`project-book-cover bg-gradient-to-br ${palettes[index % palettes.length]}`}>
      <span aria-hidden="true" className="project-book-spine" />
      <span aria-hidden="true" className="project-book-pages" />
      <span className="project-book-topline"><span className="grid size-4 place-items-center rounded-full bg-white/70 text-action"><Icon id={project.image ? 'grid' : 'code'} size={10} /></span><span>{String(index + 1).padStart(2, '0')}</span></span>
      <span className="project-book-title">{project.title}</span>
      <span className="project-book-kind">{project.kind || 'Project'}</span>
      <span className="project-book-year">{project.year || 'Portfolio'}</span>
    </span>
    <span className="project-book-caption">{project.tags[0] || project.kind || 'Project'}</span>
  </button>
}

function ProjectArtwork({ project, index }: { project: Project; index: number }) {
  const palettes = ['from-[#fad7e6] via-[#fff3f8] to-[#eadcf4]', 'from-[#eadff8] via-[#fff4f8] to-[#f7cfe0]', 'from-[#f8dce7] via-[#fff5ed] to-[#dcece6]']
  return <div className={`project-preview-art relative grid min-h-[220px] place-items-center overflow-hidden rounded-xl border border-white/80 bg-gradient-to-br ${palettes[index % palettes.length]} p-4 sm:min-h-[300px] sm:p-8`}>
    <div aria-hidden="true" className="pointer-events-none absolute inset-0 opacity-50 [background-image:radial-gradient(#ffffff_1px,transparent_1px)] [background-size:18px_18px]" />
    {project.image
      ? <div className="relative z-10 flex h-full min-h-[190px] w-full items-center justify-center rounded-lg border border-white/90 bg-white/55 p-2 shadow-[0_16px_42px_-25px_#4d23457a] sm:min-h-[260px] sm:p-3"><Photo file={project.image} alt={`Project preview: ${project.title}`} className="max-h-[290px] w-full rounded object-contain" /></div>
      : <div aria-label={`Visual preview for ${project.title}`} className="relative z-10 w-[min(100%,430px)] -rotate-1 rounded-xl border border-white/95 bg-white/80 p-3 shadow-[0_24px_55px_-32px_#4d23459c] backdrop-blur sm:p-5">
        <div className="flex items-center gap-1.5 border-b border-line/70 pb-3"><span className="size-2 rounded-full bg-[#e9a9b8]" /><span className="size-2 rounded-full bg-[#edcf93]" /><span className="size-2 rounded-full bg-[#a5cdb2]" /><span className="ml-2 h-2 w-20 rounded-full bg-blush" /></div>
        <div className="grid gap-4 py-4 sm:grid-cols-[1fr_1.1fr] sm:items-center sm:py-6">
          <div><p className={`${mono} mb-2 text-berry`}>{project.kind || 'Project preview'}</p><p className="font-display text-xl leading-tight text-action sm:text-3xl">{project.title}</p><div className="mt-4 h-2 w-3/4 rounded-full bg-petal" /><div className="mt-2 h-2 w-1/2 rounded-full bg-blush" /><div className="mt-4 flex gap-1.5">{project.tags.slice(0, 3).map(tag => <span key={tag} className="rounded-full bg-blush px-2 py-1 text-[8px] font-bold text-berry">{tag}</span>)}</div></div>
          <div className="grid grid-cols-2 gap-2"><div className="h-20 rounded-lg bg-gradient-to-br from-petal to-white shadow-inner sm:h-28" /><div className="h-20 rounded-lg bg-gradient-to-br from-[#e8ddf4] to-white shadow-inner sm:h-28" /><div className="col-span-2 h-10 rounded-lg bg-gradient-to-r from-white via-blush to-white" /></div>
        </div>
      </div>}
  </div>
}

function tiltLaptop(event: ReactPointerEvent<HTMLDivElement>) {
  if (event.pointerType !== 'mouse' || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return
  const laptop = event.currentTarget
  const bounds = laptop.getBoundingClientRect()
  if (!bounds.width || !bounds.height) return
  const x = Math.max(0, Math.min(1, (event.clientX - bounds.left) / bounds.width))
  const y = Math.max(0, Math.min(1, (event.clientY - bounds.top) / bounds.height))
  laptop.style.setProperty('--laptop-tilt-x', `${((0.5 - y) * 5 + 6).toFixed(2)}deg`)
  laptop.style.setProperty('--laptop-tilt-y', `${((x - 0.5) * 7).toFixed(2)}deg`)
  laptop.style.setProperty('--laptop-light-x', `${(x * 100).toFixed(1)}%`)
  laptop.style.setProperty('--laptop-light-y', `${(y * 100).toFixed(1)}%`)
  laptop.style.setProperty('--wallpaper-near-x', `${((x - 0.5) * 28).toFixed(1)}px`)
  laptop.style.setProperty('--wallpaper-near-y', `${((y - 0.5) * 20).toFixed(1)}px`)
  laptop.style.setProperty('--wallpaper-far-x', `${((0.5 - x) * 16).toFixed(1)}px`)
  laptop.style.setProperty('--wallpaper-far-y', `${((0.5 - y) * 12).toFixed(1)}px`)
  laptop.setAttribute('data-tilting', '')
}

function resetLaptopTilt(event: ReactPointerEvent<HTMLDivElement>) {
  const laptop = event.currentTarget
  laptop.style.removeProperty('--laptop-tilt-x')
  laptop.style.removeProperty('--laptop-tilt-y')
  laptop.style.removeProperty('--laptop-light-x')
  laptop.style.removeProperty('--laptop-light-y')
  laptop.style.removeProperty('--wallpaper-near-x')
  laptop.style.removeProperty('--wallpaper-near-y')
  laptop.style.removeProperty('--wallpaper-far-x')
  laptop.style.removeProperty('--wallpaper-far-y')
  laptop.removeAttribute('data-tilting')
}

function DesktopWallpaper() {
  const [cheered, setCheered] = useState(false)
  return <div className="desktop-wallpaper">
    <div className="wallpaper-scene" aria-hidden="true">
      <span className="wallpaper-sunwash" />
      <span className="wallpaper-orbit wallpaper-orbit-back" />
      <span className="wallpaper-orb wallpaper-orb-one" />
      <span className="wallpaper-orb wallpaper-orb-two" />
      <span className="wallpaper-petal wallpaper-petal-one" />
      <span className="wallpaper-petal wallpaper-petal-two" />
      <span className="wallpaper-ridge wallpaper-ridge-back" />
      <span className="wallpaper-ridge wallpaper-ridge-front" />
      <span className="wallpaper-glint wallpaper-glint-one">✦</span>
      <span className="wallpaper-glint wallpaper-glint-two">✧</span>
      <span className="wallpaper-glint wallpaper-glint-three">✦</span>
    </div>
    <button type="button" className="desktop-buddy" aria-label={cheered ? 'Pip says: you’ve got this. Click for another message.' : 'Pip the desktop buddy. Click for encouragement.'} aria-pressed={cheered} onClick={() => setCheered(value => !value)}>
      <span className="buddy-speech" aria-live="polite">{cheered ? 'You’ve got this!' : 'Hi, Kendra!'}</span>
      <span className="buddy-character" aria-hidden="true">
        <svg viewBox="0 0 88 88" fill="none">
          <defs>
            <radialGradient id="pipBody" cx="0" cy="0" r="1" gradientTransform="translate(29 25) rotate(54) scale(53)" gradientUnits="userSpaceOnUse"><stop stopColor="#fffdf6" /><stop offset=".54" stopColor="#fce4af" /><stop offset="1" stopColor="#eb9cbb" /></radialGradient>
            <linearGradient id="pipEdge" x1="18" y1="15" x2="70" y2="70" gradientUnits="userSpaceOnUse"><stop stopColor="white" /><stop offset="1" stopColor="#bd78a2" /></linearGradient>
          </defs>
          <path d="m44 6 9.3 22.6 24.4 2-18.6 15.8L64.7 70 44 57.5 23.3 70l5.6-23.6L10.3 30.6l24.4-2L44 6Z" fill="url(#pipBody)" stroke="url(#pipEdge)" strokeWidth="2.4" strokeLinejoin="round" />
          <path d="M31.5 40v2m25-2v2" stroke="#58334d" strokeWidth="3" strokeLinecap="round" />
          <path d="M37 49c2.1 3.1 4.4 4.6 7 4.6s4.9-1.5 7-4.6" stroke="#8c4a68" strokeWidth="2.4" strokeLinecap="round" />
          <path d="M17 48c-3 3.5-3.2 7.5-.4 9.3 2.3 1.5 5.5.1 7.5-3.1M70 46c3.8 2.3 5.3 5.9 3.5 8.6-1.5 2.3-4.8 2.2-7.8.1" stroke="#d98caf" strokeWidth="4" strokeLinecap="round" />
          <circle cx="30" cy="47" r="3" fill="#efa0a9" fillOpacity=".72" /><circle cx="58" cy="47" r="3" fill="#efa0a9" fillOpacity=".72" />
        </svg>
      </span>
      <span className="buddy-caption">Pip <span aria-hidden="true">·</span> desktop buddy</span>
    </button>
  </div>
}

function LaptopKeyboard({ onType }: { onType: (value: string) => void }) {
  const [shift, setShift] = useState(false)
  const rows = ['1234567890', 'qwertyuiop', 'asdfghjkl', 'zxcvbnm']
  const press = (value: string) => {
    if (value === 'shift') {
      setShift(current => !current)
      return
    }
    if (value === 'backspace') {
      onType('backspace')
      return
    }
    if (value === 'clear') {
      onType('clear')
      setShift(false)
      return
    }
    onType(value === 'space' ? ' ' : shift ? value.toUpperCase() : value)
    if (shift && value !== 'space') setShift(false)
  }
  return <div className="keyboard-deck" role="group" aria-label="Clickable laptop keyboard. Keys type into Search files.">
    {rows.map((row, rowIndex) => <div key={row} className={`keyboard-row ${rowIndex === 3 ? 'keyboard-row-bottom' : ''}`}>
      {rowIndex === 3 && <button type="button" aria-label="Shift" aria-pressed={shift} onClick={() => press('shift')} className={`keyboard-key keyboard-key-modifier ${shift ? 'keyboard-key-active' : ''}`}>⇧</button>}
      {Array.from(row).map(key => <button key={key} type="button" onClick={() => press(key)} className="keyboard-key">{shift ? key.toUpperCase() : key}</button>)}
      {rowIndex === 3 && <button type="button" aria-label="Backspace" title="Backspace" onClick={() => press('backspace')} className="keyboard-key keyboard-key-modifier">⌫</button>}
    </div>)}
    <div className="keyboard-row keyboard-row-utility"><button type="button" aria-label="Type a space" onClick={() => press('space')} className="keyboard-key keyboard-key-space">space</button><button type="button" aria-label="Clear project search" onClick={() => press('clear')} className="keyboard-key keyboard-key-clear">clear</button></div>
  </div>
}

function ProjectWorkspace({ matching, active, onSelect, onOpen, query, setQuery, tech, setTech, sort, setSort, technologies, clear }: {
  matching: Project[]; active: Project | null; onSelect: (project: Project) => void; onOpen: (project: Project) => void;
  query: string; setQuery: (value: string) => void; tech: string; setTech: (value: string) => void; sort: string; setSort: (value: string) => void; technologies: string[]; clear: () => void
}) {
  const [windowMode, setWindowMode] = useState<'open' | 'minimized' | 'closed'>('open')
  const [expanded, setExpanded] = useState(false)
  const searchRef = useRef<HTMLInputElement>(null)
  const activeIndex = active ? projects.indexOf(active) : 0
  const shelves = Array.from({ length: Math.ceil(matching.length / 3) }, (_, shelfIndex) => matching.slice(shelfIndex * 3, shelfIndex * 3 + 3))
  const typeFromLaptop = (key: string) => {
    if (key === 'backspace') setQuery(query.slice(0, -1))
    else if (key === 'clear') setQuery('')
    else setQuery(`${query}${key}`)
    searchRef.current?.focus()
  }
  useEffect(() => {
    if (!expanded) return
    const restoreWindow = (event: KeyboardEvent) => {
      if (event.key === 'Escape') setExpanded(false)
    }
    window.addEventListener('keydown', restoreWindow)
    return () => window.removeEventListener('keydown', restoreWindow)
  }, [expanded])
  return <div onPointerMove={expanded ? undefined : tiltLaptop} onPointerLeave={resetLaptopTilt} onPointerCancel={resetLaptopTilt} data-scroll-motion data-window-mode={windowMode} data-expanded={expanded ? 'true' : undefined} className="macbook-shell mx-auto w-full max-w-[1120px] motion-safe:data-[motion-playing]:animate-workspace-enter focus-within:animate-none">
    <div className="macbook-lid">
      <div className="macbook-screen">
        <div className="computer-menubar flex h-8 items-center justify-between gap-2 px-3 text-[9px] font-bold sm:px-4 sm:text-[10px]">
          <div className="flex min-w-0 items-center gap-2"><span className="font-display text-sm italic">KA</span><span className="hidden sm:inline">Kendra’s workspace</span><span className="text-action/40">/</span><span className="truncate">Projects</span></div>
          <div className="flex shrink-0 items-center gap-2"><span className="hidden text-muted sm:inline">{matching.length} items</span><span aria-hidden="true" className="size-1.5 rounded-full bg-[#70ae82]" /><span>Ready</span></div>
        </div>
        {windowMode === 'open' ? <div className="computer-window">
          <div className="computer-windowbar flex h-10 items-center justify-between gap-2 border-b border-line/70 px-3 sm:px-4">
            <div role="group" aria-label="Project window controls" className="flex items-center gap-1.5">
              <button type="button" aria-label="Close project window" title="Close window" onClick={() => { setExpanded(false); setWindowMode('closed') }} className="window-control window-control-close"><span /></button>
              <button type="button" aria-label="Minimize project window" title="Minimize to dock" onClick={() => { setExpanded(false); setWindowMode('minimized') }} className="window-control window-control-minimize"><span /></button>
              <button type="button" aria-label={expanded ? 'Restore project window' : 'Expand project window'} aria-pressed={expanded} title={expanded ? 'Restore window (Esc)' : 'Expand window'} onClick={() => setExpanded(value => !value)} className="window-control window-control-expand"><span /></button>
            </div>
            <p className="truncate text-[10px] font-extrabold tracking-wide text-action sm:text-xs">PROJECT LIBRARY — BOOKSHELF</p>
            <span className="w-[42px] text-right text-[9px] font-semibold text-muted">{active ? String(activeIndex + 1).padStart(2, '0') : '00'} / {String(matching.length).padStart(2, '0')}</span>
          </div>
          <div className="computer-workspace">
            <aside className="finder-sidebar min-w-0 border-b border-line/70 p-3 sm:p-4 lg:border-b-0 lg:border-r" aria-label="Project bookshelf">
              <div className="mb-3 flex items-center justify-between gap-2"><h2 className="font-display text-lg text-action sm:text-xl">Project shelf</h2><span className={`${mono} text-[8px] text-muted`}>{matching.length} BOOKS</span></div>
              <label className="grid gap-1 text-[9px] font-extrabold uppercase tracking-[.12em] text-muted">Search books<input ref={searchRef} type="search" className="finder-control" placeholder="Name or technology" value={query} onChange={event => setQuery(event.target.value)} aria-describedby="virtual-keyboard-hint" /></label><span id="virtual-keyboard-hint" className="sr-only">Use your keyboard or the clickable laptop keyboard below to search project books.</span>
              <div className="mt-2 grid grid-cols-2 gap-2 lg:grid-cols-1">
                <label className="grid min-w-0 gap-1 text-[9px] font-extrabold uppercase tracking-[.12em] text-muted">Technology<select className="finder-control" value={tech} onChange={event => setTech(event.target.value)}><option value="">All types</option>{technologies.map(tag => <option key={tag}>{tag}</option>)}</select></label>
                <label className="grid min-w-0 gap-1 text-[9px] font-extrabold uppercase tracking-[.12em] text-muted">Sort by<select className="finder-control" value={sort} onChange={event => setSort(event.target.value)}>{[['featured', 'Featured'], ['new', 'Newest'], ['old', 'Oldest'], ['az', 'Name A–Z'], ['za', 'Name Z–A']].map(([value, label]) => <option key={value} value={value}>{label}</option>)}</select></label>
              </div>
              <div className="mt-4 flex items-center justify-between border-b border-line/70 pb-1.5"><p className={`${mono} text-[8px] text-muted`}>BOOKSHELF</p>{(query || tech || sort !== 'featured') && <button type="button" onClick={clear} className="text-[9px] font-extrabold text-berry underline underline-offset-2">Reset</button>}</div>
              <div className="finder-project-list mt-1.5" aria-label="Project books">
                {shelves.map((shelf, shelfIndex) => <div key={shelfIndex} className="project-shelf-row">
                  {shelf.map((project, index) => <ProjectBook key={project.title} project={project} index={shelfIndex * 3 + index} active={active?.title === project.title} onSelect={() => onSelect(project)} />)}
                  <span aria-hidden="true" className="project-shelf-board" />
                </div>)}
                {!matching.length && <p className="rounded-xl bg-white/50 p-3 text-xs leading-relaxed text-muted">No books match these filters.</p>}
              </div>
            </aside>
            <div className="quicklook-panel min-w-0 p-3 sm:p-4 lg:p-5" role="region" aria-label="Selected project preview" aria-live="polite">
              {active ? <div key={active.title} className="project-zoom-enter h-full motion-safe:animate-project-zoom">
                <div className="mb-3 flex flex-wrap items-start justify-between gap-2 sm:mb-4">
                  <div className="min-w-0"><p className={`${mono} mb-1 text-[9px] text-berry`}>QUICK LOOK · {active.kind || 'PROJECT'}</p><h2 className="font-display text-xl leading-tight text-action sm:text-2xl">{active.title}</h2><p className="mt-1 text-[10px] font-bold text-muted">{active.year || 'Selected work'} <span aria-hidden="true">·</span> kendra / projects / {active.title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '')}</p></div>
                  <button type="button" onClick={() => onOpen(active)} className={`${glassButton} inline-flex min-h-9 shrink-0 items-center gap-1.5 rounded-lg px-2.5 text-[10px] font-extrabold sm:px-3`}>Open details <Icon id="upRight" size={14} /></button>
                </div>
                <ProjectArtwork project={active} index={activeIndex} />
                <p className="mt-3 line-clamp-3 text-xs leading-relaxed text-muted sm:mt-4 sm:text-sm">{active.description}</p>
                <div className="mt-3 flex flex-wrap items-center justify-between gap-3"><Tags tags={active.tags.slice(0, 5)} />{active.link && <a href={active.link} target="_blank" rel="noreferrer" className="inline-flex min-h-9 items-center gap-1 text-[10px] font-extrabold text-action underline decoration-petal decoration-2 underline-offset-4">Visit project <Icon id="upRight" size={13} /></a>}</div>
              </div> : <div className="grid min-h-[310px] place-items-center text-center"><div><span className={`${glassTint} mx-auto mb-3 grid size-12 place-items-center rounded-2xl text-action`}><Icon id="grid" size={22} /></span><h2 className="font-display text-xl text-action">No project selected</h2><p className="mt-1 text-xs text-muted">Clear the filters to browse all files.</p></div></div>}
            </div>
          </div>
          <div className="computer-statusbar flex h-7 items-center justify-between gap-2 border-t border-line/70 px-3 text-[8px] font-semibold text-muted sm:px-4 sm:text-[9px]"><span className="truncate">PORTFOLIO LIBRARY <span aria-hidden="true">/</span> PICK A BOOK TO PREVIEW</span><span className="shrink-0">{matching.length} ITEMS</span></div>
        </div> : <div className={`workspace-desktop ${windowMode === 'minimized' ? 'workspace-desktop-minimized' : ''}`}>
          <DesktopWallpaper />
          {windowMode === 'closed' ? <div className="workspace-shortcuts"><button type="button" onClick={() => setWindowMode('open')} className="desktop-project-shortcut"><span className="finder-file-icon grid size-12 place-items-center rounded-xl bg-white/70 text-action shadow-[0_8px_18px_-12px_#5d2855]"><Icon id="grid" size={22} /></span><span>Projects</span></button><Link to="/" className="desktop-project-shortcut"><span className="finder-file-icon grid size-12 place-items-center rounded-xl border border-white/80 bg-white/55 text-action shadow-[0_8px_18px_-12px_#5d2855]"><Icon id="home" size={21} /></span><span>Profile</span></Link></div> : <div className="workspace-dock"><span aria-hidden="true" className="text-[10px] font-bold text-muted">MINIMIZED</span><button type="button" onClick={() => setWindowMode('open')} className="dock-project-button"><span className="grid size-7 place-items-center rounded-lg bg-white/75 text-action"><Icon id="grid" size={15} /></span><span className="text-left"><span className="block text-[10px] font-extrabold text-action">Projects</span><span className="block text-[8px] text-muted">Restore window</span></span><Icon id="upRight" size={14} /></button></div>}
        </div>}
      </div>
    </div>
    <div className="macbook-base"><LaptopKeyboard onType={typeFromLaptop} /><span className="macbook-trackpad" aria-hidden="true" /></div>
  </div>
}

function ProjectDetail({ project, onClose }: { project: Project; onClose: () => void }) {
  const dialog = useRef<HTMLDialogElement>(null)
  useEffect(() => {
    dialog.current?.showModal()
  }, [])
  const feedback = `mailto:${email}?subject=${encodeURIComponent(`Feedback and suggestions: ${project.title}`)}&body=${encodeURIComponent(`Hi Kendra,\n\nI have feedback or suggestions for "${project.title}":\n\n`)}`
  return <dialog ref={dialog} onClose={onClose} onClick={e => { if (e.target === e.currentTarget) e.currentTarget.close() }} aria-labelledby="project-title" className="fixed inset-0 m-auto max-h-[90dvh] w-[min(42rem,calc(100%-2rem))] overflow-auto rounded-[24px] border border-white/90 bg-rosewash/95 p-0 text-ink shadow-2xl backdrop:bg-ink/45 backdrop:backdrop-blur-sm">
    <div className="p-5 sm:p-8">
      <div className="mb-3 flex items-center justify-between gap-3">
        <p className={`${mono} text-berry`}>{project.kind || 'Project'}{project.year ? ` / ${project.year}` : ''}</p>
        <button type="button" aria-label="Close project details" onClick={() => dialog.current?.close()} className={`${glassButton} grid size-11 cursor-pointer place-items-center`}><Icon id="close" /></button>
      </div>
      <h2 id="project-title" className="font-display text-3xl tracking-tight sm:text-4xl">{project.title}</h2>
      {project.image && <div className="mt-5 h-56 overflow-hidden rounded-xl bg-blush sm:h-72"><Photo file={project.image} alt={`Preview of ${project.title}`} className="h-full w-full object-contain" /></div>}
      <p className="my-5 text-[15px] leading-7 text-muted">{project.description}</p>
      <h3 className="mb-2 text-sm font-extrabold">{project.tagLabel || 'Tech stack'}</h3>
      <Tags tags={project.tags} />
      <div className="mt-6 flex flex-wrap gap-2">
        <a href={feedback} className={primary}>Send feedback <Icon id="mail" /></a>
        {project.link && <a href={project.link} target="_blank" rel="noreferrer" className={secondary}>Visit live project <Icon id="upRight" /></a>}
      </div>
    </div>
  </dialog>
}

function ProjectsPage() {
  const [selected, setSelected] = useState<Project | null>(null)
  const [query, setQuery] = useState('')
  const [tech, setTech] = useState('')
  const [sort, setSort] = useState('featured')
  const [activeTitle, setActiveTitle] = useState(projects[0]?.title || '')
  const technologies = [...new Set(projects.flatMap(project => project.tags))].sort((a, b) => a.localeCompare(b))
  const matching = projects.filter(project => (!tech || project.tags.includes(tech)) && [project.title, project.description, ...project.tags].join(' ').toLowerCase().includes(query.trim().toLowerCase()))
  if (sort === 'new') matching.sort((a, b) => (b.year ?? 0) - (a.year ?? 0))
  if (sort === 'old') matching.sort((a, b) => (a.year ?? Infinity) - (b.year ?? Infinity))
  if (sort === 'az') matching.sort((a, b) => a.title.localeCompare(b.title))
  if (sort === 'za') matching.sort((a, b) => b.title.localeCompare(a.title))
  const active = matching.find(project => project.title === activeTitle) || matching[0] || null
  const clear = () => { setQuery(''); setTech(''); setSort('featured') }
  return <section className={page}>
      <PageTitle title={<>Project <span className="italic text-berry">workspace</span></>} description="Choose a project book to preview its details." />
      <ProjectWorkspace matching={matching} active={active} onSelect={project => setActiveTitle(project.title)} onOpen={project => setSelected(project)} query={query} setQuery={setQuery} tech={tech} setTech={setTech} sort={sort} setSort={setSort} technologies={technologies} clear={clear} />
    {selected && <ProjectDetail key={selected.title} project={selected} onClose={() => setSelected(null)} />}
  </section>
}

function SkillGroup({ title, description, skills, quick }: { title: string; description: string; skills: Skill[]; quick?: number }) {
  const [open, setOpen] = useState(false)
  const listRef = useRef<HTMLUListElement>(null)
  useEffect(() => {
    if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return
        entry.target.setAttribute('data-skill-animated', '')
        observer.unobserve(entry.target)
      })
    }, { threshold: .5 })
    listRef.current?.querySelectorAll('[data-skill-fill]:not([data-skill-animated])').forEach(fill => observer.observe(fill))
    return () => observer.disconnect()
  }, [open])
  return <div data-scroll-motion className="grid gap-3 border-b border-line py-5 sm:grid-cols-[minmax(9rem,1fr)_minmax(0,2fr)] sm:gap-x-10 sm:py-7 motion-safe:data-[motion-playing]:animate-scroll-rise focus-within:animate-none">
    <div>
      <h2 className="font-display text-3xl text-action">{title}</h2>
      <p className="mt-1 max-w-[28ch] text-sm leading-relaxed text-muted">{description}</p>
    </div>
    <div className="min-w-0">
    <ul ref={listRef} className="divide-y divide-line border-t border-line sm:border-t-0 sm:-mt-2">
      {(open || !quick ? skills : skills.slice(0, quick)).map(([label, score]) => <li key={label} className="py-2.5 text-sm">
        <div className="flex flex-wrap items-baseline justify-between gap-x-2">
          <span className="font-bold">{label}</span><span className="tabular-nums text-muted">{score >= 70 ? 'Proficient' : score >= 50 ? 'Developing' : 'Foundational'} · {score}%</span>
        </div>
        <div aria-hidden="true" className="mt-2 h-1.5 overflow-hidden rounded-full bg-blush">
          <div data-skill-fill style={{ width: `${score}%` }} className="h-full origin-left rounded-full bg-berry motion-safe:data-[skill-animated]:animate-skill-fill" />
        </div>
      </li>)}
    </ul>
    {quick && <button type="button" aria-expanded={open} onClick={() => setOpen(!open)} className={`${secondary} mt-6 cursor-pointer`}>{open ? 'Show fewer skills' : `Show all ${skills.length} technical skills`} <Icon id={open ? 'close' : 'down'} size={16} /></button>}
    </div>
  </div>
}

function PortfolioLayout() {
  const { pathname } = useLocation()
  const pageScroll = useRef<HTMLDivElement>(null)
  const mainRef = useRef<HTMLElement>(null)
  const previousPath = useRef(pathname)
  const currentPath = pathname.replace(/\/$/, '') || '/'
  const activeIndex = nav.findIndex(item => item.to === currentPath)
  const pageLabel = currentPath === '/contacts' ? 'Contact' : (nav[activeIndex]?.fullLabel || nav[activeIndex]?.label)
  useEffect(() => {
    document.title = pageLabel && pageLabel !== 'Home' ? `${pageLabel} | ${name}` : `${name} — Portfolio`
    if (previousPath.current !== pathname) {
      previousPath.current = pathname
      pageScroll.current?.scrollTo({ top: 0, behavior: 'instant' })
      mainRef.current?.focus({ preventScroll: true })
    }
  }, [pageLabel, pathname])
  useEffect(() => {
    if (!('IntersectionObserver' in window)) return
    const preference = window.matchMedia('(prefers-reduced-motion: reduce)')
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return
        if (!preference.matches && !entry.target.contains(document.activeElement)) entry.target.setAttribute('data-motion-playing', '')
        observer.unobserve(entry.target)
      })
    }, { threshold: 0, rootMargin: '0px 0px -20px 0px' })
    mainRef.current?.querySelectorAll('[data-scroll-motion]').forEach(target => observer.observe(target))
    return () => observer.disconnect()
  }, [pathname])
  return <div className="flex h-dvh flex-col bg-[#fff9fb] bg-[radial-gradient(ellipse_at_99%_0%,#f8dee9,transparent_50%),radial-gradient(ellipse_at_1%_100%,#f3e4ee,transparent_45%)]">
    <a href="#main" className="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-3 focus:z-50 focus:rounded-lg focus:bg-action focus:p-3 focus:text-white">Skip to main content</a>
    <a href="#page-index" className="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-3 focus:z-50 focus:rounded-lg focus:bg-action focus:p-3 focus:text-white">Skip to page index</a>
    <header className={`${wrap} relative z-20 shrink-0`}>
      <div className="grid min-h-[70px] grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)] items-center gap-2 border-b border-control/55 sm:min-h-[78px] lg:gap-4">
        <Link to="/" className="flex min-h-11 items-center gap-3 justify-self-start text-action" aria-label={`${name}, home`}>
          <span aria-hidden="true" className="font-display text-[2rem] italic leading-none tracking-[-.12em]">KA.</span>
          <span className={`${mono} hidden border-l border-line pl-3 sm:inline lg:hidden xl:inline`}>Personal portfolio</span>
        </Link>
        <div className="relative lg:w-[clamp(29rem,46vw,33rem)] lg:rounded-full lg:bg-rosewash/90 lg:p-1">
          <nav aria-label="Main navigation" id="page-index" tabIndex={-1} className={`${glass} fixed inset-x-0 bottom-[calc(1rem+env(safe-area-inset-bottom))] z-50 mx-auto grid w-[min(430px,calc(100vw-1rem))] grid-cols-6 gap-0 rounded-[1.75rem] bg-rosewash/95 p-1.5 shadow-[0_14px_45px_-20px_#5d285575] motion-safe:animate-mobile-nav-rise lg:static lg:isolate lg:mx-0 lg:grid-cols-6 lg:w-full lg:translate-x-0 lg:gap-0 lg:overflow-visible lg:rounded-full lg:border-0 lg:bg-transparent lg:p-0 lg:shadow-none lg:backdrop-blur-none lg:animate-none`}>
            {activeIndex >= 0 && <span aria-hidden="true" style={{ transform: `translateX(${activeIndex * 100}%)` }} className={`${glassTint} pointer-events-none absolute inset-y-0 left-0 -z-10 hidden w-1/6 rounded-full lg:block motion-safe:transition-transform motion-safe:duration-300 motion-safe:ease-in-out`} />}
            {nav.map(({ label, fullLabel, mobileLabel, to, icon }) => <NavLink key={to} to={to} end aria-label={fullLabel || label} className="flex min-h-14 min-w-0 flex-col items-center justify-center gap-1 rounded-full px-0.5 py-1 text-[9px] font-bold leading-tight text-action transition-colors hover:bg-white/70 aria-[current=page]:bg-action-wash aria-[current=page]:font-extrabold aria-[current=page]:text-action-hover lg:min-h-12 lg:flex-row lg:gap-2 lg:rounded-full lg:px-1 lg:text-xs lg:aria-[current=page]:bg-transparent">
              <span className="lg:hidden"><Icon id={icon} size={16} /></span>
              <span className="whitespace-nowrap lg:hidden">{mobileLabel || label}</span>
              <span className="hidden whitespace-nowrap lg:inline">{label}</span>
            </NavLink>)}
          </nav>
        </div>
        <NavLink to="/contacts" end className={`${glassButton} inline-flex min-h-11 items-center gap-1.5 justify-self-end px-2.5 text-center text-sm font-extrabold leading-tight aria-[current=page]:bg-petal/55 min-[410px]:whitespace-nowrap sm:px-3.5`}>Get in touch<span className="hidden min-[410px]:block"><Icon id="upRight" size={15} /></span></NavLink>
      </div>
    </header>
    <div ref={pageScroll} className="flex min-h-0 flex-1 flex-col overflow-y-auto overscroll-y-contain scroll-smooth pb-24 motion-reduce:scroll-auto lg:pb-0">
    <main id="main" ref={mainRef} tabIndex={-1} className="min-w-0 flex-1 focus:outline-none"><Outlet /></main>
    <footer className={`${wrap} pb-3 text-muted`}>
      <div className="flex min-h-14 flex-wrap items-center justify-between gap-x-3 border-t border-line py-2 text-sm">
        <p>© {new Date().getFullYear()} {name}</p>
        <a href="#main" className="inline-flex min-h-11 items-center gap-2 font-bold text-berry hover:text-action">Back to top <Icon id="upRight" size={16} /></a>
      </div>
    </footer>
    </div>
  </div>
}

function HomePage() {
  const { hash } = useLocation()
  const legacyPage = ({ '#projects': '/projects', '#experience': '/experiences', '#education': '/educations', '#skills': '/skills', '#contact': '/contacts' } as Record<string, string>)[hash]
  if (legacyPage) return <Navigate to={legacyPage} replace />
  return <section className={page}>
      <div className="grid items-stretch gap-6 md:grid-cols-[minmax(0,1.22fr)_minmax(0,1fr)] md:gap-5 xl:gap-10">
        <div className="flex min-w-0 flex-col justify-center py-1 md:py-4">
          <p className="flex items-center gap-2 text-sm font-bold text-berry"><span aria-hidden="true" className="size-2 rounded-full bg-action" />Available for opportunities</p>
          <h1 className="my-6 font-display text-[clamp(3.2rem,min(8.6vw,15dvh),9rem)] leading-[.9] tracking-[-.063em] text-ink motion-safe:animate-cover-copy">Kendra<br />Lynne R.<br /><span className="italic text-berry">Abellana</span></h1>
          <ul className="mb-5 flex flex-wrap gap-x-4 gap-y-1 text-sm font-bold text-muted">
            {['Project Management', 'DevOps', 'Software Development'].map(item => <li key={item}>{item}</li>)}
          </ul>
          <div className="flex flex-wrap items-center gap-3">
            <Link to="/projects" className={primary}>Explore my work <Icon id="right" size={16} /></Link>
            <Link to="/contacts" className={`${secondary} whitespace-nowrap`}>Contact me <Icon id="upRight" size={16} /></Link>
          </div>
        </div>
        <PortraitStage />
      </div>
      <div className="mt-8 grid gap-3 border-t border-control/55 pt-5 sm:mt-10 sm:grid-cols-[minmax(9rem,1fr)_minmax(0,2fr)] sm:gap-8 sm:pt-6">
        <div>
          <h2 className="font-display text-3xl text-action">About me</h2>
          <p className="mt-1 text-sm font-semibold text-muted">Expected graduation: 2027</p>
        </div>
        <p className="max-w-[67ch] text-[15px] leading-relaxed text-muted">{bio}</p>
      </div>
    </section>
}

function ExperiencePage() {
  return <section className={page}>
        <PageTitle title="Experience" description="Internship experience, campus leadership, and student representation." />
          <ol className="divide-y divide-line border-b border-line">
            {experience.map((item, index) => <li key={item.title} data-scroll-motion className={`grid gap-2 px-3 py-5 sm:grid-cols-[minmax(6rem,1fr)_minmax(0,3fr)] sm:gap-x-6 sm:px-6 sm:py-6 motion-safe:data-[motion-playing]:animate-scroll-rise ${index === 0 ? `${glass} mb-3 rounded-md` : ''}`}>
              <p className="font-display text-3xl tabular-nums text-berry sm:text-4xl">{item.year || 'Campus leadership'}</p>
              <div>
                <h2 className="font-display text-[clamp(1.4rem,3vw,2.3rem)] leading-tight text-action">{item.title}</h2>
                <p className="mt-1 text-sm font-bold text-berry">{item.place}</p>
                <p className="mt-2 max-w-prose text-sm leading-relaxed text-muted">{item.description}</p>
              </div>
            </li>)}
          </ol>
      </section>
}

function EducationPage() {
  return <section className={page}>
          <PageTitle title="Education" description="My studies, qualifications, and academic recognition." />
          <div className="grid gap-5 sm:grid-cols-2">
            {education.map((item, index) => <article key={item.title} data-scroll-motion className={`motion-safe:data-[motion-playing]:animate-scroll-rise ${index === 0 ? `${glass} grid gap-4 rounded-md p-5 sm:col-span-2 sm:grid-cols-[1fr_1.7fr] sm:p-8` : 'border-t border-control/55 py-4'}`}>
              <p className={`font-display tabular-nums text-berry ${index === 0 ? 'text-[clamp(2.5rem,6vw,6rem)] leading-none' : 'mb-2 text-2xl'}`}>{item.year}</p>
              <div>
                <h2 className={`font-display leading-tight text-action ${index === 0 ? 'text-3xl sm:text-4xl' : 'text-2xl'}`}>{item.title}</h2>
                <p className="mt-1.5 text-sm font-bold text-berry">{item.place}</p>
                <p className="mt-3 text-sm leading-relaxed text-muted">{item.description}</p>
                <p className="mt-3 text-sm font-extrabold text-berry">{item.recognition}</p>
              </div>
            </article>)}
          </div>
      </section>
}

function SkillsPage() {
  return <section className={page}>
        <PageTitle title="Skills & tools" description="Ratings are conservative estimates based on documented projects, internship, and leadership experience." />
        <div className={`${glass} rounded-md px-4 last:[&>div]:border-b-0 sm:px-7`}>
          <SkillGroup title="Soft skills" description="Collaboration, leadership, communication, and project coordination." skills={softSkills} />
          <SkillGroup title="Tech stack" description="Languages, frameworks, tools, and hands-on technical competencies." skills={technicalSkills} quick={7} />
        </div>
      </section>
}

function CertificationsPage() {
  return <section className={page}>
    <PageTitle title={<>Certifications <span className="italic text-berry">& training</span></>} description="Professional credentials, completed courses, and verified achievements." />
    {certifications.length ? <div className="grid gap-4 sm:grid-cols-2">
      {certifications.map(item => <article key={`${item.title}-${item.issuer}`} className={`${glass} rounded-[1.5rem] p-5 sm:p-6`}>
        <div className="mb-4 flex items-start justify-between gap-3">
          <span className={`${glassTint} grid size-11 shrink-0 place-items-center rounded-xl text-action`}><Icon id="award" /></span>
          {item.year && <span className={`${mono} rounded-full bg-blush px-3 py-1.5 text-berry`}>{item.year}</span>}
        </div>
        <h2 className="font-display text-2xl leading-tight text-action">{item.title}</h2>
        <p className="mt-2 text-sm font-bold text-berry">{item.issuer}</p>
        {item.description && <p className="mt-3 text-sm leading-relaxed text-muted">{item.description}</p>}
        {item.credentialId && <p className="mt-4 text-xs text-muted">Credential ID: <span className="font-mono font-semibold">{item.credentialId}</span></p>}
        {item.credentialUrl && <a href={item.credentialUrl} target="_blank" rel="noreferrer" className={`${secondary} mt-5`}>Verify credential <Icon id="upRight" size={16} /></a>}
      </article>)}
    </div> : <div className={`${glass} grid min-h-52 place-items-center rounded-[1.5rem] p-6 text-center sm:min-h-64`}>
      <div className="max-w-md">
        <span aria-hidden="true" className={`${glassTint} mx-auto mb-4 grid size-14 place-items-center rounded-2xl text-action`}><Icon id="award" size={26} /></span>
        <h2 className="font-display text-2xl text-action">No certifications listed yet</h2>
        <p className="mt-2 text-sm leading-relaxed text-muted">Certifications and completed training will appear here.</p>
      </div>
    </div>}
  </section>
}

function ContactPage() {
  return <section className={page}>
        <div className="grid gap-7 lg:grid-cols-[1.15fr_1fr] lg:items-end lg:gap-10">
          <div className="min-w-0">
            <h1 className="font-display text-[clamp(3.6rem,8.9vw,9rem)] leading-[.86] tracking-[-.06em] text-action">Let’s get<br /><span className="italic text-berry">in touch.</span></h1>
            <p className="mt-5 max-w-[39ch] text-[15px] leading-relaxed text-muted">I’d love to hear from you. Whether you have a question about a project or just want to connect, feel free to reach out.</p>
            <p className="mt-5 flex items-center gap-2 text-sm font-bold text-berry"><Icon id="pin" />{location}</p>
          </div>
          <div className="relative isolate min-w-0">
            <div aria-hidden="true" className="pointer-events-none absolute -inset-2 -z-10 rounded-[2rem] bg-[radial-gradient(ellipse_at_90%_10%,#edafce,transparent_59%),radial-gradient(ellipse_at_10%_92%,#dcb6db,transparent_60%)]" />
            <div data-scroll-motion className="min-w-0 divide-y divide-line rounded-[1.65rem] border border-white/90 bg-white/40 bg-linear-to-br from-white/45 via-rosewash/10 to-white/35 px-3 py-2 shadow-[inset_0_1px_0_#fff,0_18px_50px_-24px_#5d28557a] ring-1 ring-control/20 backdrop-blur-xl sm:px-5 motion-safe:data-[motion-playing]:animate-scroll-rise focus-within:animate-none">
            {[
              { label: 'Email', value: email, href: `mailto:${email}`, icon: 'mail' },
              { label: 'Phone', value: '+63 9453956971', href: 'tel:+639453956971', icon: 'phone' },
              ...social.map(item => ({ ...item, value: '', icon: 'upRight' })),
              { label: 'Original portfolio', value: '', href: website, icon: 'globe' },
            ].map(item => <a key={item.label} href={item.href} target={item.href.startsWith('https:') ? '_blank' : undefined} rel="noreferrer" className="flex min-h-[59px] items-center gap-3 px-2 py-2 text-sm text-action underline-offset-4 transition-colors first:rounded-t-xl last:rounded-b-xl hover:bg-white/40 hover:text-berry hover:underline">
              <span className="grid size-8 shrink-0 place-items-center rounded-full border border-white/90 bg-white/45 ring-1 ring-action/15"><Icon id={item.icon} size={17} /></span>
              <span className="min-w-0"><span className="block font-extrabold">{item.label}</span>{item.value && <span className="block break-all text-muted">{item.value}</span>}</span><span className="ml-auto"><Icon id="right" size={16} /></span>
            </a>)}
            </div>
          </div>
        </div>
      </section>
}

function NotFoundPage() {
  return <section className={page}>
    <PageTitle title="Page not found" description="This page may have moved. Use the navigation or return to the portfolio home." />
    <Link to="/" className={primary}>Back to home <Icon id="right" size={16} /></Link>
  </section>
}

const router = createBrowserRouter([{
  path: '/',
  Component: PortfolioLayout,
  children: [
    { index: true, Component: HomePage },
    { path: 'projects', Component: ProjectsPage },
    { path: 'experiences', Component: ExperiencePage },
    { path: 'educations', Component: EducationPage },
    { path: 'skills', Component: SkillsPage },
    { path: 'certifications', Component: CertificationsPage },
    { path: 'contacts', Component: ContactPage },
    { path: 'experience', element: <Navigate to="/experiences" replace /> },
    { path: 'education', element: <Navigate to="/educations" replace /> },
    { path: 'contact', element: <Navigate to="/contacts" replace /> },
    { path: '*', Component: NotFoundPage },
  ],
}])

export default function App() {
  return <RouterProvider router={router} />
}
