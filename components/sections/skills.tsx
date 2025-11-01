"use client"

import { motion } from "framer-motion"
import { useInView } from "react-intersection-observer"

const skillsData = [
  {
    category: "Front-End",
    skills: ["React", "Next.js", "TypeScript", "Tailwind CSS"],
  },
  {
    category: "Motion / UI",
    skills: ["Framer Motion", "GSAP", "Lottie", "Figma"],
  },
  {
    category: "Tools / Infra",
    skills: ["Vercel", "Git", "Docker", "Web Vitals"],
  },
]

export default function Skills() {
  const { ref, inView } = useInView({
    threshold: 0.2,
    triggerOnce: true,
  })

  const containerVariants = {
    hidden: { opacity: 0 },
    visible: {
      opacity: 1,
      transition: {
        staggerChildren: 0.15,
      },
    },
  }

  const itemVariants = {
    hidden: { opacity: 0, y: 30 },
    visible: {
      opacity: 1,
      y: 0,
      transition: { duration: 0.6, ease: "easeOut" },
    },
  }

  return (
    <section ref={ref} className="w-full py-20 px-4 bg-gradient-to-b from-background to-white">
      <div className="max-w-6xl mx-auto">
        <motion.h2
          initial={{ opacity: 0, y: 20 }}
          animate={inView ? { opacity: 1, y: 0 } : {}}
          transition={{ duration: 0.6 }}
          className="text-4xl font-bold mb-12 font-space-grotesk text-foreground text-center"
        >
          SKILLS
        </motion.h2>

        <motion.div
          ref={ref}
          variants={containerVariants}
          initial="hidden"
          animate={inView ? "visible" : "hidden"}
          className="grid md:grid-cols-3 gap-8"
        >
          {skillsData.map((skillGroup) => (
            <motion.div
              key={skillGroup.category}
              variants={itemVariants}
              whileHover={{ y: -8, boxShadow: "0 20px 40px rgba(59, 179, 195, 0.15)" }}
              className="p-6 rounded-lg border border-border bg-white hover:shadow-lg transition-all cursor-pointer"
            >
              <h3 className="text-xl font-bold mb-4 font-space-grotesk text-primary">{skillGroup.category}</h3>
              <ul className="space-y-3">
                {skillGroup.skills.map((skill) => (
                  <motion.li
                    key={skill}
                    whileHover={{ x: 8, color: "#3bb3c3" }}
                    className="text-foreground font-noto-sans-jp text-sm transition-colors"
                  >
                    • {skill}
                  </motion.li>
                ))}
              </ul>
            </motion.div>
          ))}
        </motion.div>
      </div>
    </section>
  )
}
