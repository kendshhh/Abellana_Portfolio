export const name = 'Kendra Lynne R. Abellana'
export const email = 'k.abellanaaa@gmail.com'
export const location = 'Silay City, Philippines'
export const website = 'https://abellana-portfolio-psi.vercel.app'
export const bio = 'Computer Science student with hands-on experience in collaborative software development, project coordination, DevOps, and organizational leadership. Skilled in project planning, requirements analysis, CI/CD workflows, software testing, and technical documentation. Passionate about developing practical technology solutions, improving software delivery, and achieving quality results through effective teamwork.'
export const social = [
  { label: 'GitHub', href: 'https://github.com/kendshhh' },
  { label: 'LinkedIn', href: 'https://www.linkedin.com/in/itsmekendra/' },
  { label: 'Instagram', href: 'https://www.instagram.com/_kendshhh/' },
]

export type Project = {
  title: string
  year?: number
  description: string
  tags: string[]
  image?: string
  link?: string
  kind?: string
  tagLabel?: string
}

export const projects: Project[] = [
  {
    title: 'Anti-Corruption Procurement Monitoring System', year: 2026, image: 'project1.jpg',
    description: 'A machine-learning–powered system that tracks procurement items, detects overpriced materials using marketplace data, ensures transparency, and motivates users through structured gamification elements to promote accuracy, timely reporting, and compliance.',
    tags: ['PHP', 'MySQL', 'Bootstrap', 'CSS', 'JavaScript'],
  },
  {
    title: 'Tambayani', year: 2025, image: 'project3.jpg',
    description: 'TamBayani is a community-based microjob platform designed to connect people in a local area with short-term tasks or gigs. It allows unemployed youth, students, stay-at-home parents, and informal workers to find small jobs nearby, such as errands, tutoring, cleaning, or helping small businesses. At the same time, households, small businesses, and barangays can easily post tasks when they need help. The goal of TamBayani is to turn idle time into productive opportunities, helping people earn income while supporting their local community.',
    tags: ['PHP', 'MySQL', 'Bootstrap', 'CSS', 'JavaScript'],
  },
  {
    title: 'Trust Ledger', year: 2024, image: 'project2.jpg',
    description: 'The system acts as a digital ledger that automatically calculates your father’s net balance by tracking every deposit and withdrawal you enter. It ensures complete transparency by assigning unique reference IDs to transactions and requiring a detailed narrative to explain the purpose of each move. All data is stored locally in your browser, providing a professional, high-contrast dashboard for real-time financial oversight.',
    tags: ['HTML', 'CSS', 'JavaScript', 'Local Storage'],
  },
  {
    title: 'ICONCEAL', year: 2026, kind: 'Research proposal', tagLabel: 'Research focus',
    description: 'Research proposal for a virtual reality content moderation game using risk matrix-based escalation.',
    tags: ['Virtual Reality', 'Gamification'],
  },
  {
    title: 'MotionGuard', year: 2026, kind: 'Game',
    description: 'Real-time motion-tracking self-defense fitness game integrating Unity, MediaPipe and human pose estimation.',
    tags: ['Unity', 'C#', 'MediaPipe'],
  },
  {
    title: 'PhishLens', year: 2026, kind: 'Browser extension',
    description: 'PhishLens is an AI-powered Chrome extension built with HTML, CSS, and JavaScript. Its AI review uses local TF-IDF, Llama, KRR, and LightGBM models, with a Python/FastAPI backend and Neon PostgreSQL. Google Gemini is an optional server-side provider through Google’s google-genai SDK. My DevOps contributions included CI/CD workflows, GitHub Actions troubleshooting, CRUD validation, acceptance testing, and pull request verification.',
    tags: ['Chrome Extension', 'HTML', 'CSS', 'JavaScript', 'Python', 'FastAPI', 'Neon PostgreSQL', 'TF-IDF', 'Llama', 'KRR', 'LightGBM', 'Google Gemini', 'google-genai SDK', 'GitHub Actions'],
  },
  {
    title: 'Salinlahi', year: 2026, kind: 'Educational game', tagLabel: 'Contribution areas',
    description: 'Contributed to gameplay design, feature planning, user flows, requirements analysis and implementation documentation for an educational game about José Rizal.',
    tags: ['Game Design', 'Project Management'],
  },
  {
    title: 'Halinaw', kind: 'Game',
    description: 'Served as Lead Programmer on an academic role-playing battle game developed with Unity and C#.',
    tags: ['Unity', 'C#'],
  },
  {
    title: 'Thrift Shop Inventory and Reservation Management System',
    description: 'Full-stack thrift shopping platform with administrator and customer portals, inventory, shopping cart, reservations, payment settings, notifications and branding.',
    tags: ['PHP', 'Laravel 10', 'MySQL', 'Tailwind CSS', 'Alpine.js', 'Vite'],
  },
  {
    title: 'Personal Portfolio', year: 2026, link: website,
    description: 'Laravel-based professional portfolio showcasing academic achievements, technical competencies, leadership and software projects.',
    tags: ['PHP', 'Laravel', 'SQLite', 'Bootstrap'],
  },
  {
    title: 'Attendance Tracking System', year: 2026,
    description: 'Developed collaboratively with fellow IT trainees during OJT at iReply Back Office Services Inc. to support recording and monitoring attendance.',
    tags: ['PHP 8.2', 'Laravel 11', 'MySQL', 'Blade', 'Bootstrap 5.3', 'JavaScript', 'Vite'],
  },
]

export const experience = [
  { year: '2026–2027', title: 'Deputy Officer under the Batch Representative', place: 'College of Computing Studies – USLS', description: 'Supported batch representation, student engagement, communication and coordination of college initiatives.' },
  { year: '2026', title: 'On-the-Job Trainee', place: 'iReply Back Office Services Inc.', description: 'Collaborated with fellow IT trainees at iReply Back Office Services Inc. to develop an Attendance Tracking System, contributing to project planning, implementation, and testing.' },
  { year: '2025', title: 'Vice Mayor', place: 'Classroom', description: 'Assisted in class leadership, activity coordination and student representation.' },
  { year: '2024', title: 'Executive Secretary', place: 'Amazon Web Services Learning Club – USLS', description: 'Managed documentation, communications, team coordination and technical events, including AWS Community Day Visayas 2024.' },
  { year: '2024', title: 'Class Mayor', place: 'Classroom', description: 'Represented students, coordinated activities and facilitated communication between students and faculty.' },
  { year: '2023', title: 'Budget and Finance Undersecretary', place: 'Computer Science Society – USLS', description: 'Assisted in budget planning, financial documentation, expense monitoring and resource allocation.' },
]

export const education = [
  { year: '2023–2027', title: 'Bachelor of Science in Computer Science', place: 'University of St. La Salle', recognition: 'Four-time Dean’s Lister (AY 2023–2024 and 2024–2025)', description: 'Expected graduation: 2027.' },
  { year: '2021–2023', title: 'Science, Technology, Engineering, and Mathematics (STEM) Strand in Medical Science', place: 'University of St. La Salle', recognition: 'High Honors', description: 'Senior High School – STEM Strand. Graduated with High Honors.' },
  { year: '2017–2021', title: 'High School in Information and Communications Technology (ICT) Specialization', place: 'Silay Institute Inc.', recognition: 'With High Honors', description: 'This specialization focused on developing foundational skills in computer systems, programming, and digital technologies used in modern industries.' },
]

export type Certification = {
  title: string
  issuer: string
  year?: string
  credentialId?: string
  credentialUrl?: string
  description?: string
}

export const certifications: Certification[] = []

export type Skill = [string, number]
export const softSkills: Skill[] = [
  ['Teamwork & Collaboration', 82], ['Project Management', 78], ['Problem Solving', 74], ['Analytical Thinking', 72], ['Leadership', 72], ['Communication', 70], ['Adaptability', 68],
]
export const technicalSkills: Skill[] = [
  ['Technical Documentation', 78], ['Software Testing', 76], ['Requirements Analysis', 74], ['CI/CD', 70], ['GitHub', 70], ['Git', 68], ['PHP', 68], ['Bootstrap', 66], ['GitHub Actions', 65], ['HTML', 65], ['Laravel', 65], ['Release Validation', 65], ['Visual Studio Code', 65], ['CSS', 62], ['MySQL', 62], ['JavaScript', 60], ['Object-Oriented Programming', 60], ['Unity', 60], ['Debugging', 58], ['C#', 55], ['SQLite', 55], ['Tailwind CSS', 55], ['Vite', 55], ['Python', 52], ['PostgreSQL', 48], ['Alpine.js', 45], ['Chrome Extension Development', 45], ['FastAPI', 45], ['MediaPipe', 45], ['Java', 40], ['C++', 35],
]
