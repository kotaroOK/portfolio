"use client"

import { motion } from "framer-motion"
import { Button } from "@/components/ui/button"
import ParticleBackground from "@/components/ui/particle-background"

export default function Hero() {
  const containerVariants = {
    hidden: { opacity: 0 },
    visible: {
      opacity: 1,
      transition: {
        staggerChildren: 0.1,
        delayChildren: 0.2,
      },
    },
  }

  const itemVariants = {
    hidden: { opacity: 0, y: 20 },
    visible: {
      opacity: 1,
      y: 0,
      transition: { duration: 0.8, ease: "easeOut" },
    },
  }

  return (
    <section className="relative w-full min-h-screen flex items-center justify-center overflow-hidden">
      <ParticleBackground />

      <div className="relative z-10 px-4 text-center max-w-4xl">
        <motion.div variants={containerVariants} initial="hidden" animate="visible">
          <motion.h1
            variants={itemVariants}
            className="text-6xl md:text-7xl font-bold tracking-tight mb-4 font-space-grotesk"
          >
            KOTARO OKA
          </motion.h1>

          <motion.p
            variants={itemVariants}
            className="text-xl md:text-2xl text-muted-foreground mb-2 font-space-grotesk"
          >
            Front-End Engineer | Based in Chiba
          </motion.p>

          <motion.p variants={itemVariants} className="text-lg md:text-xl text-primary mb-8 font-noto-sans-jp">
            地域の魅力を、Webの力で未来へつなぐ。
          </motion.p>

          <motion.div variants={itemVariants} className="flex flex-col md:flex-row gap-4 justify-center items-center">
            <motion.div whileHover={{ scale: 1.05 }} whileTap={{ scale: 0.98 }}>
              <Button
                size="lg"
                className="bg-primary hover:bg-primary/90 text-primary-foreground font-space-grotesk font-semibold shadow-lg hover:shadow-[0_0_30px_rgba(59,179,195,0.5)]"
                onClick={() => {
                  const worksSection = document.getElementById("works")
                  worksSection?.scrollIntoView({ behavior: "smooth" })
                }}
              >
                View Works
              </Button>
            </motion.div>
            <motion.div whileHover={{ scale: 1.05 }} whileTap={{ scale: 0.98 }}>
              <Button
                size="lg"
                variant="outline"
                className="border-primary text-primary hover:bg-primary hover:text-white font-space-grotesk font-semibold bg-transparent shadow-lg hover:shadow-[0_0_30px_rgba(59,179,195,0.4)]"
                onClick={() => window.open("https://github.com", "_blank")}
              >
                GitHub
              </Button>
            </motion.div>
          </motion.div>
        </motion.div>
      </div>
    </section>
  )
}
