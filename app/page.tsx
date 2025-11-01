"use client"

import { motion } from "framer-motion"
import Hero from "@/components/sections/hero"
import About from "@/components/sections/about"
import Skills from "@/components/sections/skills"
import Works from "@/components/sections/works"
import Contact from "@/components/sections/contact"

const containerVariants = {
  hidden: { opacity: 0 },
  visible: {
    opacity: 1,
    transition: {
      staggerChildren: 0.2,
      delayChildren: 0.1,
    },
  },
}

export default function Home() {
  return (
    <main className="min-h-screen bg-background">
      <motion.div initial="hidden" animate="visible" variants={containerVariants}>
        <Hero />
        <About />
        <Skills />
        <Works />
        <Contact />
      </motion.div>
    </main>
  )
}
