"use client"

import type React from "react"

import { motion } from "framer-motion"
import { useInView } from "react-intersection-observer"
import { Button } from "@/components/ui/button"
import { Github, Mail, Twitter } from "lucide-react"
import { useState } from "react"

export default function Contact() {
  const { ref, inView } = useInView({
    threshold: 0.3,
    triggerOnce: true,
  })

  const [isSubmitting, setIsSubmitting] = useState(false)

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
    hidden: { opacity: 0, y: 30 },
    visible: {
      opacity: 1,
      y: 0,
      transition: { duration: 0.6, ease: "easeOut" },
    },
  }

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault()
    setIsSubmitting(true)
    // Simulate form submission
    await new Promise((resolve) => setTimeout(resolve, 1000))
    setIsSubmitting(false)
    alert("Thank you for your message!")
  }

  return (
    <section ref={ref} className="w-full py-20 px-4" style={{ backgroundColor: "#EAF4F0" }}>
      <div className="max-w-4xl mx-auto">
        <motion.div variants={containerVariants} initial="hidden" animate={inView ? "visible" : "hidden"}>
          <motion.h2
            variants={itemVariants}
            className="text-4xl font-bold mb-6 font-space-grotesk text-foreground text-center"
          >
            CONTACT
          </motion.h2>

          <motion.p
            variants={itemVariants}
            className="text-lg text-foreground text-center mb-12 font-noto-sans-jp max-w-2xl mx-auto"
          >
            地域の魅力を伝えるWebづくりに興味のある方は、ぜひお気軽にご連絡ください。
          </motion.p>

          <motion.form
            variants={itemVariants}
            onSubmit={handleSubmit}
            className="space-y-6 mb-12 bg-white p-8 rounded-lg shadow-sm"
          >
            <div>
              <label className="block text-sm font-semibold text-foreground mb-2 font-space-grotesk">Name</label>
              <input
                type="text"
                required
                className="w-full px-4 py-3 border border-border rounded-lg focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/30 bg-background text-foreground transition-all"
                placeholder="Your name"
              />
            </div>

            <div>
              <label className="block text-sm font-semibold text-foreground mb-2 font-space-grotesk">Email</label>
              <input
                type="email"
                required
                className="w-full px-4 py-3 border border-border rounded-lg focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/30 bg-background text-foreground transition-all"
                placeholder="your@email.com"
              />
            </div>

            <div>
              <label className="block text-sm font-semibold text-foreground mb-2 font-space-grotesk">Message</label>
              <textarea
                required
                rows={5}
                className="w-full px-4 py-3 border border-border rounded-lg focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/30 bg-background text-foreground resize-none transition-all"
                placeholder="Your message..."
              />
            </div>

            <motion.div whileHover={{ scale: 1.02 }} whileTap={{ scale: 0.98 }}>
              <Button
                type="submit"
                disabled={isSubmitting}
                className="w-full bg-primary hover:bg-primary/90 text-white font-semibold font-space-grotesk shadow-lg hover:shadow-[0_0_30px_rgba(59,179,195,0.5)]"
              >
                {isSubmitting ? "Sending..." : "Send"}
              </Button>
            </motion.div>
          </motion.form>

          <motion.div variants={itemVariants} className="flex justify-center gap-8">
            <motion.a
              whileHover={{ scale: 1.15, rotate: 5, boxShadow: "0 10px 30px rgba(59, 179, 195, 0.4)" }}
              whileTap={{ scale: 0.9 }}
              href="https://github.com"
              target="_blank"
              rel="noopener noreferrer"
              className="p-4 bg-white rounded-full hover:bg-primary/10 transition-colors shadow-md"
            >
              <Github size={24} className="text-primary" />
            </motion.a>
            <motion.a
              whileHover={{ scale: 1.15, rotate: 5, boxShadow: "0 10px 30px rgba(59, 179, 195, 0.4)" }}
              whileTap={{ scale: 0.9 }}
              href="https://twitter.com"
              target="_blank"
              rel="noopener noreferrer"
              className="p-4 bg-white rounded-full hover:bg-primary/10 transition-colors shadow-md"
            >
              <Twitter size={24} className="text-primary" />
            </motion.a>
            <motion.a
              whileHover={{ scale: 1.15, rotate: 5, boxShadow: "0 10px 30px rgba(59, 179, 195, 0.4)" }}
              whileTap={{ scale: 0.9 }}
              href="mailto:hello@kotaro.dev"
              className="p-4 bg-white rounded-full hover:bg-primary/10 transition-colors shadow-md"
            >
              <Mail size={24} className="text-primary" />
            </motion.a>
          </motion.div>
        </motion.div>
      </div>
    </section>
  )
}
