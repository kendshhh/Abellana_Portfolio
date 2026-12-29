import { useEffect, useRef, useState } from 'react'
import type { CSSProperties, PointerEvent as ReactPointerEvent, ReactNode, WheelEvent as ReactWheelEvent } from 'react'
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
    ? <div className={`grid h-full w-full place-items-center bg-blush p-4 text-center text-sm font-semibold text-berry ${className}`}>{alt} unavailable</div>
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
      stage.style.removeProperty('--tilt-z')
      stage.style.removeProperty('--badge-tilt')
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
        stage.style.setProperty('--tilt-x', `${(0.5 - y) * 8}deg`)
        stage.style.setProperty('--tilt-y', `${(x - 0.5) * 12}deg`)
        stage.style.setProperty('--badge-tilt', `${(x - 0.5) * 14}deg`)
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

  return <div ref={stageRef} className="group relative mx-auto min-h-[480px] w-full perspective-[1100px] sm:min-h-[560px] lg:min-h-[clamp(500px,61dvh,590px)]">
    <figure className="pointer-events-none absolute inset-0 transform-3d motion-safe:[transform:rotateX(var(--tilt-x,0deg))_rotateY(var(--tilt-y,0deg))] motion-safe:[transform-origin:50%_2%] motion-safe:transition-transform motion-safe:duration-300 motion-safe:ease-out">
      <div className="id-badge-swing">
      <svg aria-hidden="true" viewBox="0 0 120 116" className="absolute left-1/2 top-0 z-0 h-[112px] w-[124px] -translate-x-1/2 overflow-visible drop-shadow-[0_5px_8px_#5d28552e]">
        <path d="M14 -8C14 35 42 47 56 112M106 -8C106 35 78 47 64 112" fill="none" stroke="#b67a98" strokeLinecap="round" strokeWidth="8" />
        <path d="M14 -8C14 35 42 47 56 112M106 -8C106 35 78 47 64 112" fill="none" stroke="#fcecf3" strokeLinecap="round" strokeWidth="3" />
      </svg>
      <div aria-hidden="true" className="absolute left-1/2 top-[53px] z-20 h-6 w-10 -translate-x-1/2 rounded-md border border-white/90 bg-[linear-gradient(150deg,#ffffff,#c7b9c5_58%,#8f7d91)] shadow-[0_4px_8px_#4a324338,inset_0_1px_2px_#fff] motion-safe:[transform:translateZ(18px)]">
        <span className="absolute left-1/2 top-1/2 h-2 w-4 -translate-x-1/2 -translate-y-1/2 rounded-full border border-[#927e90]/65 bg-[#f7eef3] shadow-inner" />
      </div>
      <div className="absolute inset-x-0 bottom-0 top-[66px] mx-auto w-[min(78vw,390px)] isolate overflow-hidden rounded-[25px] border border-white/90 bg-white/50 shadow-[0_30px_65px_-32px_#5d285575,0_10px_25px_-18px_#5d285560,inset_0_1px_0_#fff] backdrop-blur-xl sm:rounded-[30px] motion-safe:[transform:translateZ(10px)]">
        <CoverArtwork />
        <div aria-hidden="true" className="absolute inset-0 bg-[linear-gradient(145deg,#fff9fc61,transparent_43%,#fff6fb38)]" />
        <div className="absolute inset-x-0 top-0 z-10 flex h-12 items-center justify-between border-b border-white/65 bg-white/40 px-4 backdrop-blur-xl">
          <span className="font-display text-xl italic font-bold tracking-[-.12em] text-action">KA.</span>
          <span className={`${mono} rounded-full border border-white/75 bg-white/45 px-2.5 py-1 text-[9px] text-action`}>Campus ID</span>
        </div>
        <div className="absolute inset-x-2 bottom-[122px] top-10 flex items-end justify-center overflow-hidden sm:inset-x-4 sm:bottom-[130px]">
          <Photo file="kendra-profile.jpg" alt={`Portrait of ${name}`} eager className="h-full w-full object-contain object-bottom mix-blend-multiply motion-safe:animate-cover-portrait" />
        </div>
        <div aria-hidden="true" className="absolute inset-0 bg-[radial-gradient(ellipse_at_var(--light-x,50%)_var(--light-y,50%),#ffffff62,transparent_54%)] opacity-0 transition-opacity duration-300 motion-safe:group-data-[tilting]:opacity-100" />
        <figcaption className={`${glass} absolute inset-x-2 bottom-2 z-10 rounded-2xl px-4 py-3 text-action sm:inset-x-3 sm:bottom-3 sm:px-5 sm:py-4 motion-safe:[transform:translateZ(20px)]`}>
          <span className={`${mono} text-[9px] text-berry`}>Computer Science Student</span>
          <span className="mt-1 block font-display text-lg font-semibold leading-tight sm:text-xl">{name}</span>
          <span className="mt-1 block text-xs font-semibold text-muted sm:text-sm">University of St. La Salle · 2027</span>
        </figcaption>
      </div>
      </div>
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

function ArchiveVolume({ project, index, offset, active, total, onOpen, onPreview }: { project: Project; index: number; offset: number; active: boolean; total: number; onOpen: () => void; onPreview: (project: Project | null) => void }) {
  const palettes = [
    ['#e7b5ca', '#783b61'], ['#d8c8ef', '#55436f'], ['#f0d0ac', '#8a4d66'],
    ['#bfd9d0', '#4e625e'], ['#e3a9a8', '#71414b'], ['#c4cde6', '#4e5677'],
  ]
  const distance = Math.abs(offset)
  const visibleOffset = Math.max(-4, Math.min(4, offset))
  const [coverLight, coverDark] = palettes[index % palettes.length]
  const angle = visibleOffset * -2
  const depth = active ? 78 : -distance * 16
  const scale = active ? 1.08 : Math.max(.62, .91 - distance * .065)
  const x = 11 + visibleOffset * 26
  const y = 31 + visibleOffset * 21
  const style: CSSProperties = {
    left: `${x}%`,
    top: `${y}%`,
    transform: 'translate(-50%, -50%)',
    opacity: distance > 4 ? 0 : 1,
    zIndex: 20 - distance,
    pointerEvents: distance > 4 ? 'none' : 'auto',
  }
  return <button type="button" data-project-title={project.title} style={style} tabIndex={distance > 4 ? -1 : 0} onClick={onOpen} onPointerEnter={event => { if (event.pointerType === 'mouse') onPreview(project) }} onPointerLeave={event => { if (event.pointerType === 'mouse' && document.activeElement !== event.currentTarget) onPreview(null) }} onFocus={() => onPreview(project)} onBlur={event => { if (!event.currentTarget.matches(':hover')) onPreview(null) }} aria-haspopup="dialog" aria-pressed={active} aria-label={`Open ${project.title} details, ${index + 1} of ${total}`} className={`archive-volume ${active ? 'archive-volume-active' : ''}`}>
    <span style={{ '--book-depth': `${depth}px`, '--book-angle': `${angle}deg`, '--book-scale': scale } as CSSProperties} className="archive-volume-model">
      <span aria-hidden="true" className="archive-volume-pages" />
      <span className="archive-volume-spine" aria-hidden="true" />
      <span className="archive-volume-cover" style={{ '--cover-light': coverLight, '--cover-dark': coverDark } as CSSProperties}>
        {project.image && <Photo file={project.image} alt={`Cover artwork for ${project.title}`} className="archive-volume-art" />}
        <span aria-hidden="true" className="archive-volume-shade" />
        <span className="archive-volume-brand">KA <span aria-hidden="true">/</span> PROJECT ARCHIVE</span>
        <span className="archive-volume-title">{project.title}</span>
        <span className="archive-volume-kind">{project.kind || 'Selected work'}</span>
        <span className="archive-volume-year">{project.year || 'PORTFOLIO'}</span>
      </span>
    </span>
  </button>
}

function ProjectArchive({ matching, active, onSelect, onOpen, query, setQuery, tech, setTech, sort, setSort, technologies, clear, searchRef }: {
  matching: Project[]; active: Project | null; onSelect: (project: Project) => void; onOpen: (project: Project) => void;
  query: string; setQuery: (value: string) => void; tech: string; setTech: (value: string) => void; sort: string; setSort: (value: string) => void; technologies: string[]; clear: () => void;
  searchRef: { current: HTMLInputElement | null }
}) {
  const [indexOpen, setIndexOpen] = useState(false)
  const [hoveredTitle, setHoveredTitle] = useState('')
  const wheelTimer = useRef<number | null>(null)
  const activeIndex = active ? matching.findIndex(project => project.title === active.title) : -1
  const currentIndex = Math.max(activeIndex, 0)
  const preview = matching.find(project => project.title === hoveredTitle) || active
  const previewIndex = preview ? matching.findIndex(project => project.title === preview.title) : -1
  const offsetFor = (index: number) => {
    const rawOffset = index - currentIndex
    return rawOffset > matching.length / 2 ? rawOffset - matching.length : rawOffset < -matching.length / 2 ? rawOffset + matching.length : rawOffset
  }
  const previewOffset = previewIndex >= 0 ? offsetFor(previewIndex) : 0
  const previewLabelStyle: CSSProperties = {
    left: `clamp(12px, ${24 + previewOffset * 26}%, calc(100% - min(230px, 32vw) - 12px))`,
    top: `clamp(12px, ${23 + previewOffset * 21}%, calc(100% - 54px))`,
  }
  const move = (direction: number) => {
    if (!matching.length) return
    onSelect(matching[(currentIndex + direction + matching.length) % matching.length])
  }
  const handleWheel = (event: ReactWheelEvent<HTMLDivElement>) => {
    const delta = Math.abs(event.deltaX) > Math.abs(event.deltaY) ? event.deltaX : event.deltaY
    if (Math.abs(delta) < 22 || wheelTimer.current !== null || matching.length < 2) return
    event.preventDefault()
    move(delta > 0 ? 1 : -1)
    wheelTimer.current = window.setTimeout(() => { wheelTimer.current = null }, 420)
  }
  useEffect(() => () => { if (wheelTimer.current !== null) window.clearTimeout(wheelTimer.current) }, [])
  useEffect(() => {
    const openBookFromTarget = (target: EventTarget | null) => {
      if (!(target instanceof Element)) return
      const book = target.closest<HTMLElement>('.archive-volume')
      const project = matching.find(item => item.title === book?.dataset.projectTitle)
      if (project) onOpen(project)
    }
    const onMouseDown = (event: MouseEvent) => {
      if (event.button === 0) openBookFromTarget(event.target)
    }
    const onPointerDown = (event: PointerEvent) => {
      if (event.pointerType !== 'mouse' && event.button === 0) openBookFromTarget(event.target)
    }
    document.addEventListener('mousedown', onMouseDown, true)
    document.addEventListener('pointerdown', onPointerDown, true)
    return () => {
      document.removeEventListener('mousedown', onMouseDown, true)
      document.removeEventListener('pointerdown', onPointerDown, true)
    }
  }, [matching, onOpen])
  return <section className="project-archive" aria-label="Interactive project archive">
    <header className="archive-header">
      <div className="archive-heading-wrap"><p className="archive-eyebrow">KA <span aria-hidden="true">/</span> PROJECT ARCHIVE</p><h2 className="archive-heading">Collected work</h2></div>
      <div className="archive-header-actions">
        <button type="button" aria-pressed={indexOpen} onClick={() => setIndexOpen(value => !value)} className="archive-tool-button">Browse all <span aria-hidden="true">↗</span></button>
      </div>
    </header>
    <div className="archive-filterbar">
      <label className="archive-field archive-search-field">Search<input ref={searchRef} type="search" placeholder="Project title or technology" value={query} onChange={event => setQuery(event.target.value)} aria-describedby="archive-keyboard-hint" /></label>
      <label className="archive-field">Focus<select value={tech} onChange={event => setTech(event.target.value)}><option value="">All</option>{technologies.map(tag => <option key={tag}>{tag}</option>)}</select></label>
      <label className="archive-field">Order<select value={sort} onChange={event => setSort(event.target.value)}>{[['featured', 'Featured'], ['new', 'Newest'], ['old', 'Oldest'], ['az', 'A–Z'], ['za', 'Z–A']].map(([value, label]) => <option key={value} value={value}>{label}</option>)}</select></label>
      {(query || tech || sort !== 'featured') && <button type="button" onClick={clear} className="archive-reset">Reset</button>}
      <span id="archive-keyboard-hint" className="sr-only">Use your keyboard or the clickable laptop keys below to search the archive.</span>
    </div>
    <div className="archive-stage" tabIndex={0} aria-label="Project books. Use the left and right arrow keys or scroll to browse." onKeyDown={event => { if (event.key === 'ArrowRight') { event.preventDefault(); move(1) } else if (event.key === 'ArrowLeft') { event.preventDefault(); move(-1) } }} onWheel={handleWheel}>
      <span aria-hidden="true" className="archive-stage-halo" />
      <span aria-hidden="true" className="archive-stage-shelf" />
      {matching.map((project, index) => <ArchiveVolume key={project.title} project={project} index={index} total={matching.length} offset={offsetFor(index)} active={active?.title === project.title} onOpen={() => onOpen(project)} onPreview={project => setHoveredTitle(project?.title || '')} />)}
      {matching.length > 1 && <>
        <button type="button" aria-label="Previous project" onClick={() => move(-1)} className="archive-arrow archive-arrow-previous"><Icon id="right" size={17} /></button>
        <button type="button" aria-label="Next project" onClick={() => move(1)} className="archive-arrow archive-arrow-next"><Icon id="right" size={17} /></button>
      </>}
      {!matching.length && <div className="archive-empty"><span className="archive-eyebrow">NO MATCHES</span><p>Try another title or focus area.</p></div>}
      {preview && <div key={preview.title} style={previewLabelStyle} aria-live="polite" aria-atomic="true" className="archive-hover-label"><span className="archive-hover-title">{preview.title}</span><span className="archive-hover-meta">{preview.kind || 'PROJECT'}{preview.year ? ` · ${preview.year}` : ''}</span></div>}
      {indexOpen && <div className="archive-index-panel" role="dialog" aria-label="Project index">
        <div className="archive-index-heading"><div><p className="archive-eyebrow">ARCHIVE INDEX</p><span>{matching.length} titles</span></div><button type="button" aria-label="Close project index" onClick={() => setIndexOpen(false)} className="archive-index-close"><Icon id="close" size={16} /></button></div>
        <div className="archive-index-list">{matching.map((project, index) => <button type="button" key={project.title} onClick={() => { onSelect(project); setIndexOpen(false) }} className={`archive-index-item ${active?.title === project.title ? 'archive-index-item-active' : ''}`}><span>{String(index + 1).padStart(2, '0')}</span><strong>{project.title}</strong><span>{project.year || '—'}</span></button>)}</div>
      </div>}
    </div>
  </section>
}

function moveScreenContents(event: ReactPointerEvent<HTMLDivElement>) {
  if (event.pointerType !== 'mouse' || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return
  const screen = event.currentTarget
  const bounds = screen.getBoundingClientRect()
  if (!bounds.width || !bounds.height) return
  const x = Math.max(0, Math.min(1, (event.clientX - bounds.left) / bounds.width))
  const y = Math.max(0, Math.min(1, (event.clientY - bounds.top) / bounds.height))
  screen.style.setProperty('--wallpaper-near-x', `${((x - 0.5) * 28).toFixed(1)}px`)
  screen.style.setProperty('--wallpaper-near-y', `${((y - 0.5) * 20).toFixed(1)}px`)
  screen.style.setProperty('--wallpaper-far-x', `${((0.5 - x) * 16).toFixed(1)}px`)
  screen.style.setProperty('--wallpaper-far-y', `${((0.5 - y) * 12).toFixed(1)}px`)
}

function resetScreenContents(event: ReactPointerEvent<HTMLDivElement>) {
  const screen = event.currentTarget
  screen.style.removeProperty('--wallpaper-near-x')
  screen.style.removeProperty('--wallpaper-near-y')
  screen.style.removeProperty('--wallpaper-far-x')
  screen.style.removeProperty('--wallpaper-far-y')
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
  const activeIndex = active ? Math.max(0, matching.findIndex(project => project.title === active.title)) : 0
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
  return <div data-window-mode={windowMode} data-expanded={expanded ? 'true' : undefined} className="macbook-shell mx-auto w-full max-w-[1120px]">
    <div className="macbook-lid">
      <div onPointerMove={moveScreenContents} onPointerLeave={resetScreenContents} onPointerCancel={resetScreenContents} className="macbook-screen">
        <div className="computer-menubar flex h-8 items-center justify-between gap-2 px-3 text-[9px] font-bold sm:px-4 sm:text-[10px]">
          <div className="flex min-w-0 items-center gap-2"><span className="font-display text-sm italic">KA</span><span className="hidden sm:inline">Kendra’s workspace</span><span className="text-action/40">/</span><span className="truncate">Project library</span></div>
          <div className="flex shrink-0 items-center gap-2"><span className="hidden text-muted sm:inline">{matching.length} items</span><span aria-hidden="true" className="size-1.5 rounded-full bg-[#70ae82]" /><span>Ready</span></div>
        </div>
        {windowMode === 'open' ? <div data-scroll-motion className="computer-window motion-safe:data-[motion-playing]:animate-project-rise focus-within:animate-none">
          <div className="computer-windowbar flex h-7 items-center justify-between gap-2 border-b border-line/70 px-3 sm:px-4">
            <div role="group" aria-label="Project window controls" className="flex items-center gap-0.5">
              <button type="button" aria-label="Close project window" title="Close window" onClick={() => { setExpanded(false); setWindowMode('closed') }} className="window-control window-control-close"><span /></button>
              <button type="button" aria-label="Minimize project window" title="Minimize to dock" onClick={() => { setExpanded(false); setWindowMode('minimized') }} className="window-control window-control-minimize"><span /></button>
              <button type="button" aria-label={expanded ? 'Restore project window' : 'Expand project window'} aria-pressed={expanded} title={expanded ? 'Restore window (Esc)' : 'Expand window'} onClick={() => setExpanded(value => !value)} className="window-control window-control-expand"><span /></button>
            </div>
            <p className="truncate text-[9px] font-extrabold tracking-wide text-action sm:text-[10px]">KA — COLLECTION</p>
            <span className="w-9 text-right text-[8px] font-semibold text-muted">{active ? String(activeIndex + 1).padStart(2, '0') : '00'} / {String(matching.length).padStart(2, '0')}</span>
          </div>
          <div className="computer-workspace archive-workspace">
            <ProjectArchive matching={matching} active={active} onSelect={onSelect} onOpen={onOpen} query={query} setQuery={setQuery} tech={tech} setTech={setTech} sort={sort} setSort={setSort} technologies={technologies} clear={clear} searchRef={searchRef} />
          </div>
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
  const openedAt = useRef(0)
  useEffect(() => {
    openedAt.current = performance.now()
    dialog.current?.showModal()
  }, [])
  const feedback = `mailto:${email}?subject=${encodeURIComponent(`Feedback and suggestions: ${project.title}`)}&body=${encodeURIComponent(`Hi Kendra,\n\nI have feedback or suggestions for "${project.title}":\n\n`)}`
  const coverPalette = [
    ['#e7b5ca', '#783b61'], ['#d8c8ef', '#55436f'], ['#f0d0ac', '#8a4d66'],
    ['#bfd9d0', '#4e625e'], ['#e3a9a8', '#71414b'], ['#c4cde6', '#4e5677'],
  ]
  const coverIndex = Math.max(0, projects.findIndex(item => item.title === project.title)) % coverPalette.length
  const [coverLight, coverDark] = coverPalette[coverIndex]
  return <dialog ref={dialog} onClose={onClose} onClick={e => { if (e.target === e.currentTarget && performance.now() - openedAt.current > 500) e.currentTarget.close() }} aria-labelledby="project-title" className="archive-detail-dialog fixed inset-0 m-auto max-h-[90dvh] w-[min(58rem,calc(100%-2rem))] overflow-visible rounded-[22px] border border-white/90 bg-transparent p-0 text-ink shadow-2xl backdrop:bg-ink/50 backdrop:backdrop-blur-sm">
    <div className="archive-open-book">
      <aside className="archive-detail-cover" style={{ '--cover-light': coverLight, '--cover-dark': coverDark } as CSSProperties} aria-label={`${project.title} book cover`}>
        {project.image && <Photo file={project.image} alt="" className="archive-detail-cover-art" />}
        <span className="archive-detail-cover-shade" aria-hidden="true" />
        <span className="archive-detail-cover-brand">KA <span aria-hidden="true">/</span> PROJECT ARCHIVE</span>
        <span className="archive-detail-cover-title">{project.title}</span>
        <span className="archive-detail-cover-kind">{project.kind || 'Selected work'}</span>
        <span className="archive-detail-cover-year">{project.year || 'PORTFOLIO'}</span>
      </aside>
      <section className="archive-detail-page">
        <div className="archive-detail-topline">
          <p className={`${mono} text-berry`}>{project.kind || 'Project'}{project.year ? ` / ${project.year}` : ''}</p>
          <button type="button" aria-label="Close project details" onClick={() => dialog.current?.close()} className={`${glassButton} grid size-10 cursor-pointer place-items-center`}><Icon id="close" /></button>
        </div>
        <h2 id="project-title" className="archive-detail-title font-display text-3xl tracking-tight sm:text-4xl">{project.title}</h2>
        <p className="archive-detail-description text-[15px] leading-7 text-muted">{project.description}</p>
        <div className="archive-detail-stack">
          <h3 className="mb-2 text-sm font-extrabold">{project.tagLabel || 'Tech stack'}</h3>
          <Tags tags={project.tags} />
        </div>
        <div className="archive-detail-actions">
          <a href={feedback} className={primary}>Send feedback <Icon id="mail" /></a>
          {project.link && <a href={project.link} target="_blank" rel="noreferrer" className={secondary}>Visit live project <Icon id="upRight" /></a>}
        </div>
      </section>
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
      <PageTitle title={<>Project <span className="italic text-berry">workspace</span></>} description="Click a project book to open it and explore the details." />
      <ProjectWorkspace matching={matching} active={active} onSelect={project => setActiveTitle(project.title)} onOpen={project => { setActiveTitle(project.title); setSelected(project) }} query={query} setQuery={setQuery} tech={tech} setTech={setTech} sort={sort} setSort={setSort} technologies={technologies} clear={clear} />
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
    <div ref={pageScroll} className="flex min-h-0 flex-1 flex-col overflow-x-clip overflow-y-auto overscroll-y-contain scroll-smooth pb-24 motion-reduce:scroll-auto lg:pb-0">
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
      <div data-scroll-motion className="mt-8 grid gap-3 border-t border-control/55 pt-5 motion-safe:data-[motion-playing]:animate-scroll-rise sm:mt-10 sm:grid-cols-[minmax(9rem,1fr)_minmax(0,2fr)] sm:gap-8 sm:pt-6">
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
