"use client"

import { motion } from "framer-motion"
import { useInView } from "react-intersection-observer"

const techStack = [
  { name: "Next.js", icon: "⚡" },
  { name: "React", icon: "⚛️" },
  { name: "TypeScript", icon: "📘" },
  { name: "Tailwind CSS", icon: "🎨" },
  { name: "Framer Motion", icon: "✨" },
  { name: "Vercel", icon: "▲" },
]

export default function About() {
  const { ref, inView } = useInView({
    threshold: 0.2,
    triggerOnce: true,
  })

  const containerVariants = {
    hidden: { opacity: 0 },
    visible: {
      opacity: 1,
      transition: {
        staggerChildren: 0.1,
      },
    },
  }

  const itemVariants = {
    hidden: { opacity: 0, x: -30 },
    visible: {
      opacity: 1,
      x: 0,
      transition: { duration: 0.6, ease: "easeOut" },
    },
  }

  const techItemVariants = {
    hidden: { opacity: 0, y: 20 },
    visible: (i: number) => ({
      opacity: 1,
      y: 0,
      transition: { duration: 0.5, delay: i * 0.05, ease: "easeOut" },
    }),
  }

  return (
    <section ref={ref} className="w-full py-20 px-4 bg-white">
      <div className="max-w-6xl mx-auto">
        <motion.div
          variants={containerVariants}
          initial="hidden"
          animate={inView ? "visible" : "hidden"}
          className="grid md:grid-cols-2 gap-12"
        >
          <motion.div variants={itemVariants}>
            <h2 className="text-4xl font-bold mb-6 font-space-grotesk text-foreground">About Me</h2>
            <p className="text-lg text-muted-foreground leading-relaxed font-noto-sans-jp mb-4">
              千葉を拠点に、UIとユーザー体験にこだわったWeb実装を行っています。
            </p>
            <p className="text-base text-muted-foreground leading-relaxed">
              Regional Future
              は、技術を通じて地域の魅力を世界に発信することの重要性を信じています。ユーザー中心の設計と、信頼できるパフォーマンスで、デジタルの力を活かしたビジネス成長を支援します。
            </p>
          </motion.div>

          <motion.div variants={itemVariants}>
            <h3 className="text-2xl font-bold mb-6 font-space-grotesk text-foreground">Tech Stack</h3>
            <p className="text-sm text-muted-foreground mb-6">This portfolio is built with:</p>
            <div className="grid grid-cols-2 gap-4">
              {techStack.map((tech, i) => (
                <motion.div
                  key={tech.name}
                  custom={i}
                  variants={techItemVariants}
                  initial="hidden"
                  animate={inView ? "visible" : "hidden"}
                  whileHover={{ scale: 1.08, rotateZ: 2, boxShadow: "0 10px 30px rgba(59, 179, 195, 0.4)" }}
                  className="p-4 rounded-lg border border-border bg-card hover:bg-secondary/10 transition-colors cursor-pointer"
                >
                  <div className="text-2xl mb-2">{tech.icon}</div>
                  <div className="font-semibold text-sm font-space-grotesk text-foreground">{tech.name}</div>
                </motion.div>
              ))}
            </div>
          </motion.div>
        </motion.div>
      </div>
    </section>
  )
}
